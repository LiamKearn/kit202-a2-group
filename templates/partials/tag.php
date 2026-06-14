<?php
declare(strict_types=1);
defined('INTERNAL') || die;
/** @noinspection PhpFullyQualifiedNameUsageInspection */
/** @var \Magnesium\ViewModel\Partial\TagViewModel $vm */
?>
<li><a href="?article_tag=<?= e($vm->name) ?>"><?= e($vm->name) ?></a></li>
