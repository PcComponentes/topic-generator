<?php
declare(strict_types=1);

namespace PcComponentes\TopicGenerator\Tests;

use PcComponentes\TopicGenerator\Company;
use PcComponentes\TopicGenerator\Service;
use PcComponentes\TopicGenerator\Topic;
use PHPUnit\Framework\TestCase;

final class TopicTest extends TestCase
{
    public function testGeneratesTheTopicAndReusesEachCompanyAndServiceInstance(): void
    {
        $company = new class extends Company {
            public function name(): string
            {
                return 'pccomponentes';
            }
        };
        $service = new class extends Service {
            public function name(): string
            {
                return 'stock';
            }
        };

        self::assertSame($company::instance(), $company::instance());
        self::assertSame($service::instance(), $service::instance());
        self::assertSame(
            'pccomponentes.stock.v1.event.article.created',
            Topic::generate($company::instance(), $service::instance(), 'v1', 'event', 'article', 'created'),
        );
    }
}
