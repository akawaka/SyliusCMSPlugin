<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

final class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('akawaka_sylius_cms');
        $rootNode = $treeBuilder->getRootNode();
        $rootNode
            ->addDefaultsIfNotSet()
            ->children()
                ->arrayNode('hook_prefixes')
                    ->info('Twig hook namespaces content blocks can be attached to (e.g. add your application\'s own hooks).')
                    ->scalarPrototype()->cannotBeEmpty()->end()
                    ->defaultValue(['sylius_shop'])
                    ->requiresAtLeastOneElement()
                ->end()
                ->scalarNode('preview_cache_pool')
                    ->info('Service id of the PSR-6 cache pool holding unsaved page previews (replace it to isolate or decorate the storage).')
                    ->defaultValue('cache.app')
                    ->cannotBeEmpty()
                ->end()
                ->arrayNode('media')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->arrayNode('allowed_filters')
                            ->info('LiipImagine filter sets the builder lets choose for a media (all of them when empty, except the admin thumbnail).')
                            ->scalarPrototype()->cannotBeEmpty()->end()
                            ->defaultValue([])
                        ->end()
                        ->arrayNode('mime_types')
                            ->info('Accepted types of uploaded images.')
                            ->scalarPrototype()->cannotBeEmpty()->end()
                            ->defaultValue(['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/avif'])
                            ->requiresAtLeastOneElement()
                        ->end()
                        ->integerNode('max_size')
                            ->info('Maximum size of an uploaded image, in bytes.')
                            ->defaultValue(10 * 1024 * 1024)
                            ->min(1)
                        ->end()
                    ->end()
                ->end()
            ->end()
        ;

        return $treeBuilder;
    }
}
