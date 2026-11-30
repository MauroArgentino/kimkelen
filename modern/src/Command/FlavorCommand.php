<?php

namespace App\Command;

use App\Flavor\FlavorRegistry;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:flavor',
    description: 'Muestra o cambia el flavor activo de Kimkëlen',
)]
final class FlavorCommand extends Command
{
    public function __construct(private readonly FlavorRegistry $flavors, private readonly string $projectDir)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('flavor', InputArgument::OPTIONAL, 'Nombre del flavor a activar');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $requested = $input->getArgument('flavor');

        if ($requested === null) {
            $io->title('Flavor activo: ' . $this->flavors->currentName());
            $io->definitionList(...array_map(
                fn (string $name, array $data) => [$name => $data['label'] . ' — ' . $data['description']],
                $this->flavors->names(),
                array_values($this->flavors->all()),
            ));
            $io->note('Para cambiarlo: php bin/console app:flavor <nombre>');

            return Command::SUCCESS;
        }

        $name = (string) $requested;
        if (!$this->flavors->exists($name)) {
            $io->error(sprintf('Flavor desconocido "%s". Disponibles: %s', $name, implode(', ', $this->flavors->names())));

            return Command::FAILURE;
        }

        $file = $this->projectDir . '/.env.local';
        $lines = is_file($file) ? file($file, FILE_IGNORE_NEW_LINES) ?: [] : [];
        $replaced = false;

        foreach ($lines as $i => $line) {
            if (preg_match('/^FLAVOR=/', $line)) {
                $lines[$i] = 'FLAVOR=' . $name;
                $replaced = true;
                break;
            }
        }
        if (!$replaced) {
            $lines[] = 'FLAVOR=' . $name;
        }

        file_put_contents($file, implode(PHP_EOL, $lines) . PHP_EOL);

        $io->success(sprintf(
            'Flavor "%s" guardado en %s. Reiniciá el servidor para aplicar el cambio.',
            $name,
            $file,
        ));

        return Command::SUCCESS;
    }
}
