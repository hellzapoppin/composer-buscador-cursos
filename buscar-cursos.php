#!/usr/bin/env php
<?php

require __DIR__ . '/vendor/autoload.php';

// Teste::metodo();
// exit();

use GuzzleHttp\Client;
use Symfony\Component\DomCrawler\Crawler;
use Alura\BuscadorDeCursos\Buscador;

$client = new Client(['base_uri' => 'https://www.alura.com.br/']);
$crawler = new Crawler();

$buscador = new Buscador($client, $crawler);
$cursos = $buscador->buscar('/busca?query=php');

foreach ($cursos as $curso) {
  echo exibeMensagem($curso);
}