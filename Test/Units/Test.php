<?php

namespace atoum\AtoumBundle\Test\Units;

use atoum\atoum;
use Faker;
use Symfony\Component\Finder\Finder;
use Symfony\Component\HttpKernel\KernelInterface;

/**
 * @property Faker\Generator $faker
 *
 * @method \Faker\Generator faker($locale = 'en_US')
 */
abstract class Test extends atoum\test
{
    /** @var string|null */
    protected $class;

    /** @var KernelInterface|null */
    protected $kernel;

    /** @var bool */
    protected $kernelReset = true;

    public function __construct(?atoum\adapter $adapter = null, ?atoum\annotations\extractor $annotationExtractor = null, ?atoum\asserter\generator $asserterGenerator = null, ?atoum\test\assertion\manager $assertionManager = null, ?\Closure $reflectionClassFactory = null)
    {
        parent::__construct($adapter, $annotationExtractor, $asserterGenerator, $assertionManager, $reflectionClassFactory);

        $this->setTestNamespace('Tests\Units');
    }

    /**
     * @return $this
     */
    public function setAssertionManager(?atoum\test\assertion\manager $assertionManager = null): static
    {
        $self = $this;

        $returnFaker = function ($locale = 'en_US') use ($self) {
            return $self->getFaker($locale);
        };

        parent::setAssertionManager($assertionManager)
            ->getAssertionManager()
                ->setHandler('faker', $returnFaker)
        ;

        return $this;
    }

    /**
     * @return $this|void
     */
    protected function setClassAnnotations(atoum\annotations\extractor $extractor)
    {
        parent::setClassAnnotations($extractor);

        $test = $this;

        $extractor
            ->setHandler('resetKernel', function ($value) use ($test) { $test->enableKernelReset(atoum\annotations\extractor::toBoolean($value)); })
            ->setHandler('noResetKernel', function () use ($test) { $test->enableKernelReset(false); })
        ;
    }

    /**
     * @param string $locale
     *
     * @return Faker\Generator
     */
    public function getFaker($locale = 'en_US')
    {
        return Faker\Factory::create($locale);
    }

    /**
     * Creates a Kernel.
     *
     * Available options:
     *
     *  * environment
     *  * debug
     *
     * @param array<string, mixed> $options An array of options
     *
     * @return KernelInterface A KernelInterface instance
     */
    protected function createKernel(array $options = []): KernelInterface
    {
        if (null === $this->class) {
            $this->class = $this->getKernelClass();
        }

        /** @var class-string<KernelInterface> $class */
        $class = $this->class;

        return new $class(
            $options['environment'] ?? 'test',
            $options['debug'] ?? true,
        );
    }

    /**
     * Returns the kernel class to boot, in this order:
     *
     *  1. the KERNEL_CLASS environment variable, as Symfony's KernelTestCase does
     *     (Symfony Flex projects define it in .env.test);
     *  2. App\Kernel, the kernel of every Symfony Flex project;
     *  3. a "*Kernel.php" file found in getKernelDirectory() (Symfony 3 layout),
     *     which is then required.
     *
     * @return string The Kernel class name
     *
     * @throws \RuntimeException
     */
    protected function getKernelClass()
    {
        $class = $_SERVER['KERNEL_CLASS'] ?? $_ENV['KERNEL_CLASS'] ?? getenv('KERNEL_CLASS');
        if (is_string($class) && '' !== $class) {
            if (!class_exists($class)) {
                throw new \RuntimeException(sprintf('Class "%s" doesn\'t exist or cannot be autoloaded. Check that the KERNEL_CLASS value matches the fully-qualified class name of your Kernel or override the %s::createKernel() method.', $class, static::class));
            }

            return $class;
        }

        if (class_exists('App\Kernel')) {
            return 'App\Kernel';
        }

        $dir = $this->getKernelDirectory();

        $finder = new Finder();
        $finder->name('*Kernel.php')->depth(0)->in($dir);
        $results = iterator_to_array($finder);
        if (!count($results)) {
            throw new \RuntimeException(sprintf('Impossible to find a Kernel file, set the KERNEL_CLASS environment variable or override the %1$s::getKernelDirectory() method or %1$s::createKernel() method.', get_class($this)));
        }

        $file = current($results);
        $class = $file->getBasename('.php');

        require_once $file;

        return $class;
    }

    /**
     * Override this method if needed.
     *
     * @return string
     */
    protected function getKernelDirectory()
    {
        $dir = getcwd().'/app';
        if (!is_dir($dir)) {
            $dir = dirname($dir);
        }

        return $dir;
    }

    /**
     * return Kernel.
     */
    public function getKernel(): KernelInterface
    {
        if (null === $this->kernel) {
            $this->kernel = $this->createKernel();
        }

        return $this->kernel;
    }

    /**
     * Enable or disable kernel reseting on client creation.
     *
     * @param bool $kernelReset
     *
     * @return static
     */
    public function enableKernelReset($kernelReset)
    {
        $this->kernelReset = (bool) $kernelReset;

        return $this;
    }
}
