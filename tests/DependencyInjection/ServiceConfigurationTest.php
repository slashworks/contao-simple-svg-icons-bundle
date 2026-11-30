<?php

declare(strict_types=1);

/*
 * This file is part of Contao Simple SVG Icons Bundle.
 *
 * (c) slashworks
 *
 * @license LGPL-3.0-or-later
 */

namespace Slashworks\ContaoSimpleSvgIconsBundle\Tests\DependencyInjection;

use PHPUnit\Framework\TestCase;
use Slashworks\ContaoSimpleSvgIconsBundle\ContaoSimpleSvgIconsBundle;
use Slashworks\ContaoSimpleSvgIconsBundle\DataContainer\General;
use Slashworks\ContaoSimpleSvgIconsBundle\EventListener\BackendAssetsListener;
use Slashworks\ContaoSimpleSvgIconsBundle\InsertTag\SvgInsertTag;
use Slashworks\ContaoSimpleSvgIconsBundle\SimpleSvgIcons;
use Slashworks\ContaoSimpleSvgIconsBundle\Svg\InlineSvgRenderer;
use Slashworks\ContaoSimpleSvgIconsBundle\Svg\SpriteIconRenderer;
use Slashworks\ContaoSimpleSvgIconsBundle\Svg\SvgSpriteRepository;
use Slashworks\ContaoSimpleSvgIconsBundle\Widget\SvgIconSelect;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class ServiceConfigurationTest extends TestCase
{
    public function testRegistersTheServices(): void
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.project_dir', '/project');
        $container->setParameter('kernel.environment', 'test');
        $container->setParameter('kernel.build_dir', sys_get_temp_dir());

        $bundle = new ContaoSimpleSvgIconsBundle();
        $extension = $bundle->getContainerExtension();

        $this->assertNotNull($extension);

        $extension->load([], $container);

        foreach ([SvgInsertTag::class, InlineSvgRenderer::class, BackendAssetsListener::class] as $id) {
            $this->assertTrue($container->hasDefinition($id), $id);
            $this->assertTrue($container->getDefinition($id)->isAutoconfigured(), $id);
        }

        // Public services (callbacks, widget and deprecated facade)
        foreach ([General::class, SpriteIconRenderer::class, SvgSpriteRepository::class] as $id) {
            $this->assertTrue($container->getDefinition($id)->isPublic(), $id);
        }

        foreach ([SvgIconSelect::class, SimpleSvgIcons::class, ContaoSimpleSvgIconsBundle::class] as $id) {
            // Symfony >= 6.3 registers excluded classes with the "container.excluded" tag
            $this->assertTrue(!$container->hasDefinition($id) || $container->getDefinition($id)->hasTag('container.excluded'), $id);
        }

        $this->assertSame(
            ['$projectDir' => '/project'],
            array_map(
                static fn ($binding) => $container->resolveEnvPlaceholders($container->getParameterBag()->resolveValue($binding->getValues()[0])),
                array_intersect_key($container->getDefinition(InlineSvgRenderer::class)->getBindings(), ['$projectDir' => true]),
            ),
        );
    }
}
