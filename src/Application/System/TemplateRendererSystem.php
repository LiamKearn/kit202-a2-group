<?php
declare(strict_types=1);

namespace Magnesium\Application\System;

defined('INTERNAL') || die;

use Magnesium\ViewModel\AbstractViewModel;

class TemplateRendererSystem extends AbstractApplicationSystem
{
    public function renderViewModelsTemplate(AbstractViewModel $vm): string
    {
        $vm->parent = null;

        // TODO: One of these has a this, double check, might need to do stuff with ->call(null) etc.
        // Intentionally limit scope to isolate templates, e.g. they can't capture this.
        $render = static function (AbstractViewModel $vm) use (&$render): string {
            $vm->renderChild = static function (AbstractViewModel $childVm) use ($render, $vm) {
                $childVm->parent = $vm;
                return $render($childVm);
            };
            try {
                ob_start();
                // TODO: Figure out constants in phpstan
                // @phpstan-ignore constant.notFound
                include BASE_PATH . DIRECTORY_SEPARATOR . 'templates' . DIRECTORY_SEPARATOR . $vm->templateName() . '.php';
            } finally {
                return (string)ob_get_clean();
            }
        };

        return $render($vm);
    }
}