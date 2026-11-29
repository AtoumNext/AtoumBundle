<?php

namespace atoum\AtoumBundle\tests\units\DependencyInjection;

use atoum\atoum;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class AtoumExtension extends atoum\test
{
    public function testDoesNotExtendTheDeprecatedHttpKernelExtension(): void
    {
        // Symfony\Component\HttpKernel\DependencyInjection\Extension is deprecated since symfony/http-kernel 8.1.
        $this
            ->testedClass->isSubclassOf(\Symfony\Component\DependencyInjection\Extension\Extension::class)
            ->boolean(is_subclass_of($this->getTestedClassName(), 'Symfony\Component\HttpKernel\DependencyInjection\Extension'))->isFalse()
        ;
    }

    public function testLoadRegistersTheBundlesParameterAndTheCommand(): void
    {
        $this
            ->given($container = new ContainerBuilder())
            ->and($this->newTestedInstance())
            ->when($this->testedInstance->load([['bundles' => []]], $container))
            ->then
                ->array($container->getParameter('atoum.bundles'))->isEmpty()
                ->boolean($container->hasDefinition(\atoum\AtoumBundle\Command\AtoumCommand::class))->isTrue()
                ->array($container->getDefinition(\atoum\AtoumBundle\Command\AtoumCommand::class)->getTags())->hasKey('console.command')
                ->string($this->testedInstance->getAlias())->isEqualTo('atoum')
        ;
    }
}
