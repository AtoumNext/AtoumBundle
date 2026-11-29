<?php

namespace atoum\AtoumBundle\tests\units\Command;

use atoum\atoum;
use atoum\AtoumBundle\Command\AtoumCommand as TestedCommand;
use atoum\AtoumBundle\Configuration\BundleContainer;
use Symfony\Component\Console\Input\ArgvInput;

class AtoumCommand extends atoum\test
{
    public function testEveryShortcutIsASingleLetter(): void
    {
        // Symfony Console reads "-ncc" as "-n -c -c": a longer shortcut can never be typed.
        $this
            ->given($command = $this->newCommand(sys_get_temp_dir()))
            ->then
                ->array(array_filter(
                    $command->getDefinition()->getOptions(),
                    fn ($option) => null !== $option->getShortcut() && strlen($option->getShortcut()) > 1,
                ))->isEmpty()
        ;
    }

    public function testLongOptionsAreParsed(): void
    {
        $this
            ->given($command = $this->newCommand(sys_get_temp_dir()))
            ->and($input = new ArgvInput(['atoum', '--no-code-coverage', '--bootstrap-file=tests/bootstrap.php', '--max-children-number=2']))
            ->if($input->bind($command->getDefinition()))
            ->then
                ->boolean($input->getOption('no-code-coverage'))->isTrue()
                ->string($input->getOption('bootstrap-file'))->isEqualTo('tests/bootstrap.php')
                ->string($input->getOption('max-children-number'))->isEqualTo('2')
        ;
    }

    public function testDefaultBootstrapFileIsTestsBootstrapWhenItExists(): void
    {
        $this
            ->given($projectDir = sys_get_temp_dir().'/atoum-bundle-'.uniqid())
            ->and(mkdir($projectDir.'/tests', 0o777, true))
            ->and(touch($projectDir.'/tests/bootstrap.php'))
            ->if($command = $this->newCommand($projectDir))
            ->then
                ->string($command->getDefaultBootstrapFile())->isEqualTo($projectDir.'/tests/bootstrap.php')
        ;

        unlink($projectDir.'/tests/bootstrap.php');
        rmdir($projectDir.'/tests');
        rmdir($projectDir);
    }

    public function testDefaultBootstrapFileIsComposerAutoloaderOtherwise(): void
    {
        $this
            ->given($projectDir = sys_get_temp_dir().'/atoum-bundle-'.uniqid())
            ->if($command = $this->newCommand($projectDir))
            ->then
                ->string($command->getDefaultBootstrapFile())->isEqualTo($projectDir.'/vendor/autoload.php')
        ;
    }

    private function newCommand(string $projectDir): TestedCommand
    {
        $kernel = new \mock\Symfony\Component\HttpKernel\KernelInterface();
        $this->calling($kernel)->getProjectDir = $projectDir;

        return new TestedCommand(new BundleContainer(), $kernel);
    }
}
