<?php

namespace atoum\AtoumBundle\tests\units\Test\Units;

use atoum\atoum;

class Test extends atoum\test
{
    public function testClass(): void
    {
        $this->testedClass->isSubclassOf('\\atoum\\atoum\\test');
    }

    public function testSetAssertionManager(): void
    {
        $this
            ->if($object = new \mock\atoum\AtoumBundle\Test\Units\Test())
            ->and($manager = new \mock\atoum\atoum\test\assertion\manager())
            ->then
                ->object($object->setAssertionManager($manager))->isIdenticalTo($object)
                ->mock($manager)
                    ->call('setHandler')->withArguments('faker')->once()
            /* @var \atoum\AtoumBundle\Test\Units\Test $object */
            ->if($object = new \mock\atoum\AtoumBundle\Test\Units\Test())
            /* @var \Faker\Generator $generator */
            ->and($this->calling($object)->getFaker = $generator = new \mock\Faker\Generator())
            ->and($this->calling($generator)->__call->doesNothing())
            ->then
                ->variable($object->faker->{$provider = uniqid()}())
                ->mock($generator)
                    ->call('__call')->withArguments($provider)->once()
        ;
    }

    public function testGetFaker()
    {
        $this
            ->if($object = new \mock\atoum\AtoumBundle\Test\Units\Test())
            ->then
                ->object($faker = $object->getFaker())->isInstanceOf('\\Faker\\Generator')
                ->object($object->getFaker())
                    ->isInstanceOf('\\Faker\\Generator')
                    ->isNotIdenticalTo($faker)
        ;
    }

    public function testGetKernelClassUsesKernelClassEnvironmentVariable(): void
    {
        $this
            ->given($_SERVER['KERNEL_CLASS'] = \ArrayObject::class)
            ->if($object = new \mock\atoum\AtoumBundle\Test\Units\Test())
            ->then
                ->string($this->getKernelClassOf($object))->isEqualTo(\ArrayObject::class)
        ;
    }

    public function testGetKernelClassFailsOnUnknownKernelClass(): void
    {
        $this
            ->given($_SERVER['KERNEL_CLASS'] = 'App\DoesNotExist\Kernel')
            ->if($object = new \mock\atoum\AtoumBundle\Test\Units\Test())
            ->then
                ->exception(fn () => $this->getKernelClassOf($object))
                    ->isInstanceOf(\RuntimeException::class)
                    ->message->contains('Class "App\DoesNotExist\Kernel" doesn\'t exist')
        ;
    }

    public function testGetKernelClassFallsBackToAppKernel(): void
    {
        $this
            ->given($this->unsetKernelClass())
            ->and(eval('namespace App; class Kernel {}'))
            ->if($object = new \mock\atoum\AtoumBundle\Test\Units\Test())
            ->then
                ->string($this->getKernelClassOf($object))->isEqualTo('App\Kernel')
        ;
    }

    public function testGetKernelClassFallsBackToKernelFileOfKernelDirectory(): void
    {
        $this
            ->given($this->unsetKernelClass())
            ->and($dir = sys_get_temp_dir().'/atoum-bundle-'.uniqid())
            ->and(mkdir($dir))
            ->and($kernel = 'Legacy'.uniqid().'Kernel')
            ->and(file_put_contents($dir.'/'.$kernel.'.php', '<?php class '.$kernel.' {}'))
            ->if($object = new class($dir) extends \atoum\AtoumBundle\Test\Units\Test {
                public function __construct(private string $kernelDirectory)
                {
                    parent::__construct();
                }

                protected function getKernelDirectory(): string
                {
                    return $this->kernelDirectory;
                }
            })
            ->then
                ->string($this->getKernelClassOf($object))->isEqualTo($kernel)
                ->boolean(class_exists($kernel, false))->isTrue()
        ;

        unlink($dir.'/'.$kernel.'.php');
        rmdir($dir);
    }

    private function getKernelClassOf(\atoum\AtoumBundle\Test\Units\Test $object): string
    {
        return (new \ReflectionMethod($object, 'getKernelClass'))->invoke($object);
    }

    private function unsetKernelClass(): void
    {
        unset($_SERVER['KERNEL_CLASS'], $_ENV['KERNEL_CLASS']);
        putenv('KERNEL_CLASS');
    }
}
