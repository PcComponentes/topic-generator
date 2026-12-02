<?php
declare(strict_types=1);

namespace PcComponentes\TopicGenerator;

/** @phpstan-consistent-constructor */
abstract class ClassAsKeyMultiton
{
    /** @var array<class-string<self>, self> */
    private static array $instances = [];

    protected static function instance(): static
    {
        $key = static::class;

        if (false === \array_key_exists($key, self::$instances)) {
            self::$instances[$key] = new static();
        }

        $instance = self::$instances[$key];
        \assert($instance instanceof static);

        return $instance;
    }
}
