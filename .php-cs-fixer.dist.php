<?php

$finder = (new PhpCsFixer\Finder())
  ->in(__DIR__)
  ->exclude('src/resources')
;

return (new PhpCsFixer\Config())
  ->setRules([
    '@Symfony' => true,
  ])
  ->setFinder($finder)
  ->setIndent('  ')
  ->setLineEnding("\n")
;
