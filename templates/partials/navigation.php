<?php
declare(strict_types=1);
defined('INTERNAL') || die;
/** @noinspection PhpFullyQualifiedNameUsageInspection */
/** @var \Magnesium\ViewModel\Partial\NavigationViewModel $vm */
?>
<header>
    <nav>
        <div class="brand">
            <img alt="The magnesium flask icon" src="<?= $vm->logoPath ?>"/>
            <h1>MAGnesium</h1>
        </div>

        <div class="nav-menu-items">
            <ul>
                <?php foreach ($vm->navigationItems as $path => $info): ?>
                    <li>
                        <?php if ($info['isActive']): ?>
                            <?= $info['name'] ?>
                        <?php else: ?>
                            <a href="<?= $path ?>"><?= $info['name'] ?></a>
                        <?php endif ?>
                    </li>
                <?php endforeach ?>
            </ul>
            <div class="nav-menu-account-controls">
                <?php if ($vm->userIsLoggedIn): ?>
                    <ul>
                        <li>
                            <span>Hello. <?= e($vm->userDisplayName) ?>.</span>
                            <a href="<?= $vm->signOutLink ?>">Sign out</a>
                        </li>
                    </ul>
                <?php else: ?>
                    <ul>
                        <li>
                            <span>Hello. </span>
                            <a href="<?= $vm->signInLink ?>">Sign In</a>
                        </li>
                    </ul>
                <?php endif ?>
            </div>
        </div>
    </nav>
</header>

