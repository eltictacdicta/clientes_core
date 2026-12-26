<?php

declare(strict_types=1);

namespace Tests\ClientesCore\Controller;

use FSFramework\Security\CsrfManager;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

require_once FS_FOLDER . '/base/fs_controller.php';
require_once dirname(__DIR__, 2) . '/extras/clientes_controller.php';

/**
 * index.php?page=ventas_cliente&cod=X&action=delete borraba el cliente: el
 * guard del core da por buenos los GET.
 */
final class MutationRequiresPostTest extends TestCase
{
    #[Test]
    public function aGetRequestNeverPassesTheMutationGuard(): void
    {
        $this->assertFalse($this->guard(Request::create('/?page=ventas_cliente&cod=1&action=delete')));
    }

    #[Test]
    public function aPostWithoutTokenIsRejected(): void
    {
        $this->assertFalse($this->guard(Request::create('/', 'POST', ['action' => 'delete'])));
    }

    #[Test]
    public function aPostWithAValidTokenPasses(): void
    {
        $this->assertTrue($this->guard(Request::create('/', 'POST', [
            CsrfManager::FIELD_NAME => CsrfManager::generateToken(),
        ])));
    }

    private function guard(Request $request): bool
    {
        $controller = (new \ReflectionClass(\clientes_controller::class))->newInstanceWithoutConstructor();
        (new \ReflectionProperty(\fs_controller::class, 'request'))->setValue($controller, $request);
        (new \ReflectionProperty(\fs_controller::class, 'core_log'))->setValue($controller, new \fs_core_log('test'));

        return (new \ReflectionMethod($controller, 'requireMutationCsrf'))->invoke($controller);
    }
}
