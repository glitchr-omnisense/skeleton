<?php

// DoctrineBundle before BaseBundle: omnibase's Doctrine mapping replaces the metadata driver
// after DoctrineBundle's own passes have read it.
return [
    Symfony\Bundle\FrameworkBundle\FrameworkBundle::class => ['all' => true],
    Symfony\Bundle\TwigBundle\TwigBundle::class => ['all' => true],
    Symfony\Bundle\SecurityBundle\SecurityBundle::class => ['all' => true],
    Doctrine\Bundle\DoctrineBundle\DoctrineBundle::class => ['all' => true],
    Base\BaseBundle::class => ['all' => true],
];
