<?php
/*O método slugify da classe Sligify disponibilizada pelo pacote cocur/Slugify converte uma string em uma URL amigável, retirando acentos e unindo as palavras com um (-)*/
require_once __DIR__ . '/vendor/autoload.php'; //__DIR__ é uma constante mágica que retorna o diretório atual do arquivo. require_once '/vendor/autoload.php' permite usar as bibliotecas instaladas via Composer.

use Cocur\Slugify\Slugify;

$slugify = new Slugify();
echo $slugify->slugify("Alguém me salva por favor", "-");