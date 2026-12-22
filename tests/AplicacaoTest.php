<?php

namespace Tests;

use PHPUnit\Framework\TestCase;

/** Sobe o servidor embutido do PHP com um banco temporário e navega pelo app. */
class AplicacaoTest extends TestCase
{
    private const SENHA = 'Lockbox#123';

    private static $servidor;
    private static string $url;
    private static string $banco;
    private static string $log;

    private $curl;

    public static function setUpBeforeClass(): void
    {
        self::$banco = sys_get_temp_dir() . '/lockbox-' . bin2hex(random_bytes(6)) . '.sqlite';
        self::$log = self::$banco . '.log';

        $socket = stream_socket_server('tcp://127.0.0.1:0');
        $endereco = stream_socket_get_name($socket, false);
        fclose($socket);
        self::$url = "http://{$endereco}";

        $ambiente = ['DB_DATABASE' => self::$banco] + getenv();
        $raiz = dirname(__DIR__);
        $saida = [1 => ['file', self::$log, 'a'], 2 => ['file', self::$log, 'a']];

        $setup = proc_open([PHP_BINARY, 'database/setup.php'], $saida, $pipes, $raiz, $ambiente);
        self::assertSame(0, proc_close($setup), 'o setup do banco falhou');

        self::$servidor = proc_open(
            [PHP_BINARY, '-d', 'display_errors=1', '-d', 'error_reporting=-1', '-S', $endereco, '-t', 'public'],
            $saida,
            $pipes,
            $raiz,
            $ambiente
        );

        for ($i = 0; $i < 100; $i++) {
            if ($conexao = @stream_socket_client("tcp://{$endereco}", timeout: 1)) {
                fclose($conexao);

                return;
            }
            usleep(50_000);
        }

        self::fail('o servidor de teste não subiu');
    }

    public static function tearDownAfterClass(): void
    {
        proc_terminate(self::$servidor);
        proc_close(self::$servidor);
        @unlink(self::$banco);
        @unlink(self::$log);
    }

    protected function setUp(): void
    {
        $this->curl = curl_init();
        curl_setopt_array($this->curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_COOKIEFILE => '',
            CURLOPT_TIMEOUT => 10,
        ]);
    }

    public function test_paginas_publicas_abrem(): void
    {
        $this->assertStringContainsString('Começar', $this->get('/'));
        $this->assertStringContainsString('Criar conta', $this->get('/login'));
    }

    public function test_enderecos_inexistentes_retornam_404(): void
    {
        foreach (['/nao-existe', '/..%2fconfig', '/database.sqlite', '/config.php'] as $caminho) {
            $this->get($caminho, 404);
        }
    }

    public function test_cadastro_e_login(): void
    {
        $html = $this->post('/registrar', '/login', [
            'nome' => 'Nova Pessoa',
            'email' => 'nova@example.com',
            'email_confirmacao' => 'nova@example.com',
            'senha' => self::SENHA,
        ]);
        $this->assertStringContainsString('Registrado com sucesso!', $html);

        $this->assertStringContainsString('Seja bem-vindo, Nova Pessoa!', $this->login('nova@example.com'));

        $this->assertStringContainsString('Criar conta', $this->post('/logout', '/', []));
        $this->assertStringNotContainsString('Oi, Nova Pessoa', $this->get('/'));
    }

    public function test_cadastro_recusa_email_repetido(): void
    {
        $html = $this->post('/registrar', '/login', [
            'nome' => 'Outra Ana',
            'email' => 'ANA@example.com',
            'email_confirmacao' => 'ANA@example.com',
            'senha' => self::SENHA,
        ]);

        $this->assertStringContainsString('já está sendo usado', $html);
    }

    public function test_login_invalido_mostra_a_mesma_mensagem(): void
    {
        $mensagem = 'Usuário ou senha estão incorretos!';

        $this->assertStringContainsString($mensagem, $this->login('ana@example.com', 'errada'));
        $this->assertStringContainsString($mensagem, $this->login('ninguem@example.com', 'errada'));
        $this->assertStringContainsString('O campo senha é obrigatório.', $this->login('ana@example.com', ''));
    }

    public function test_login_troca_o_id_da_sessao(): void
    {
        $this->get('/login');
        $antes = curl_getinfo($this->curl, CURLINFO_COOKIELIST);

        $this->login();

        $this->assertNotEmpty($antes);
        $this->assertNotSame($antes, curl_getinfo($this->curl, CURLINFO_COOKIELIST));
    }

    public function test_nome_do_usuario_e_escapado(): void
    {
        $this->post('/registrar', '/login', [
            'nome' => '<script>alert(1)</script>',
            'email' => 'xss@example.com',
            'email_confirmacao' => 'xss@example.com',
            'senha' => self::SENHA,
        ]);

        $html = $this->login('xss@example.com');

        $this->assertStringContainsString('Oi, &lt;script&gt;alert(1)', $html);
        $this->assertStringNotContainsString('<script>alert(1)', $html);
    }

    public function test_logout_por_get_nao_encerra_a_sessao(): void
    {
        $this->login();

        $this->assertStringContainsString('Oi, Ana Demo', $this->get('/logout'));
    }

    public function test_post_sem_token_csrf_e_recusado(): void
    {
        $this->requisicao('/registrar', 419, ['nome' => 'x']);
    }

    private function login(string $email = 'ana@example.com', string $senha = self::SENHA): string
    {
        return $this->post('/login', '/login', compact('email', 'senha'));
    }

    private function get(string $caminho, int $status = 200): string
    {
        return $this->requisicao($caminho, $status);
    }

    /** Abre a página do formulário, pega o token CSRF e envia os dados. */
    private function post(string $caminho, string $pagina, array $dados, int $status = 200): string
    {
        preg_match('/name="csrf_token" value="(\w+)"/', $this->get($pagina), $token);

        return $this->requisicao($caminho, $status, $dados + ['csrf_token' => $token[1]]);
    }

    private function requisicao(string $caminho, int $status, ?array $dados = null): string
    {
        curl_setopt($this->curl, CURLOPT_URL, self::$url . $caminho);
        $dados === null
            ? curl_setopt($this->curl, CURLOPT_HTTPGET, true)
            : curl_setopt($this->curl, CURLOPT_POSTFIELDS, $dados);

        $html = curl_exec($this->curl);

        $this->assertIsString($html, curl_error($this->curl));
        $this->assertSame($status, curl_getinfo($this->curl, CURLINFO_RESPONSE_CODE), "{$caminho}\n{$html}");
        $this->assertDoesNotMatchRegularExpression('/<b>(Warning|Notice|Deprecated|Fatal error)<\/b>/', $html);

        return $html;
    }
}
