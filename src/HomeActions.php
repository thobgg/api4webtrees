<?php

declare(strict_types=1);

namespace Api4Webtrees;

use Fisharebest\Webtrees\Auth;
use Fisharebest\Webtrees\DB;
use Fisharebest\Webtrees\I18N;
use Fisharebest\Webtrees\Module\FamilyTreeNewsModule;
use Fisharebest\Webtrees\Module\HtmlBlockModule;
use Fisharebest\Webtrees\Module\ModuleBlockInterface;
use Fisharebest\Webtrees\Registry;
use Fisharebest\Webtrees\Services\HomePageService;
use Fisharebest\Webtrees\Statistics;
use Fisharebest\Webtrees\Validator;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

use function explode;
use function in_array;
use function strip_tags;

/**
 * Stufe 61 - was der Verwalter auf die Startseite des Baums geschrieben hat: die Neuigkeiten (Block "Neuigkeiten") und
 * die HTML-Bloecke. Nur Bloecke, die auf der Startseite dieses Baums stehen und die webtrees dem Benutzer zeigt
 * (HomePageService::treeBlocks), in der Reihenfolge der Seite. Die Texte sind HTML, wie der Verwalter sie geschrieben hat.
 */
trait HomeActions
{
    public function getHomeAction(ServerRequestInterface $request): ResponseInterface
    {
        $tree    = Validator::attributes($request)->tree();
        $service = Registry::container()->get(HomePageService::class);
        $news    = null;
        $blocks  = [];

        // Seine Bloecke bekommt ein Baum erst, wenn seine Startseite zum ersten Mal geoeffnet wird - bis dahin gelten
        // die Vorgaben (gedcom_id -1, sonst die des Kerns). Die API legt bei einer Abfrage nichts an und liest sie nur.
        $owner = DB::table('block')->where('gedcom_id', '=', $tree->id())->exists() ? $tree->id() : -1;
        $available = $service->availableTreeBlocks($tree, Auth::user());

        foreach ([ModuleBlockInterface::MAIN_BLOCKS, ModuleBlockInterface::SIDE_BLOCKS] as $location) {
            $rows = DB::table('block')
                ->where('gedcom_id', '=', $owner)
                ->where('location', '=', $location)
                ->orderBy('block_order')
                ->pluck('module_name', 'block_id')
                ->all();

            if ($rows === [] && $owner === -1 && !DB::table('block')->where('gedcom_id', '=', -1)->exists()) {
                foreach (ModuleBlockInterface::DEFAULT_TREE_PAGE_BLOCKS[$location] as $class) {
                    $default = $available->first(static fn ($module): bool => $module instanceof $class);

                    if ($default !== null) {
                        $rows[] = $default->name();
                    }
                }
            }

            foreach ($rows as $block_id => $module_name) {
                $module = $available->get($module_name);

                if ($module instanceof FamilyTreeNewsModule && $news === null) {
                    // wie der Block: alle Neuigkeiten des Baums, die neueste zuerst
                    $news = DB::table('news')
                        ->where('gedcom_id', '=', $tree->id())
                        ->orderByDesc('updated')
                        ->get()
                        ->map(static fn (object $row): array => [
                            'id'      => (int) $row->news_id,
                            'subject' => (string) $row->subject,
                            'body'    => (string) $row->body,
                            'updated' => Registry::timestampFactory()->fromString((string) $row->updated)->format('c'),
                        ])
                        ->all();
                }

                if ($module instanceof HtmlBlockModule) {
                    $settings  = DB::table('block_setting')->where('block_id', '=', (int) $block_id)->pluck('setting_value', 'setting_name');
                    $languages = (string) ($settings['languages'] ?? '');

                    // Nur in den Sprachen, fuer die der Block gedacht ist
                    if ($languages !== '' && !in_array(I18N::languageTag(), explode(',', $languages), true)) {
                        continue;
                    }

                    // Eingebettete Zahlen (#totalIndividuals# ...) setzt der Kern ein
                    $statistics = Registry::container()->get(Statistics::class);

                    $blocks[] = [
                        'id'       => (int) $block_id,
                        'location' => $location,
                        'title'    => strip_tags($statistics->embedTags((string) ($settings['title'] ?? ''))),
                        'html'     => $statistics->embedTags((string) ($settings['html'] ?? '')),
                    ];
                }
            }
        }

        return response(['news' => $news, 'htmlBlocks' => $blocks]);
    }
}
