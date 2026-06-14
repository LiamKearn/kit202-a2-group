<?php
declare(strict_types=1);
defined('INTERNAL') || die;
/** @noinspection PhpFullyQualifiedNameUsageInspection */
/** @var \Magnesium\ViewModel\Page\SignInViewModel $vm */
?>
<main id="signin">
    <section id="email-entry">
        <header>
            <h1>Sign In</h1>
        </header>
        <form name="signin" method="post" action="<?= $vm->signInSubmissionEndpoint ?>" novalidate>
            <fieldset id="email-input">
                <div class="form-element">
                    <label for="signin-email">Email Address:</label>
                    <span hidden id="signin-email-display"></span>
                    <input type="text" id="signin-email" name="signin-email" autocomplete="email"
                           placeholder="you@example.org">
                </div>
            </fieldset>
            <fieldset id="password-input" disabled hidden>
                <div class="form-element">
                    <label for="signin-password">Password:</label>
                    <input type="password" id="signin-password" name="signin-password"
                           autocomplete="current-password"
                           placeholder="Password">
                </div>
            </fieldset>
            <div class="split-equal">
                <button class="danger" type="reset">Reset</button>
                <button class="primary" type="submit" id="signin-button">Continue</button>
            </div>
            <input type="hidden" name="csrf-token" value="<?= htmlspecialchars($vm->CSRFToken) ?>">
        </form>
    </section>
    <section id="signup-info" hidden>
        <header>
            <h1>Create your account</h1>
        </header>
        <p>
            🚀 Ready to level up your journey? Fill out the form below to join our thriving community!
        </p>
        <p>
            ✨ Please share a valid email and your professional credentials.
        </p>
        <p>
            🔐 Pro-tip: Secure your future with a rock-solid password. Let’s get after it! #GrowthMindset
            #SecurityFirst
        </p>
        <form name="signup" method="post" action="<?= $vm->signUpSubmissionEndpoint ?>" novalidate>
            <fieldset disabled>
                <div class="form-element">
                    <label for="email">Email Address:</label>
                    <span id="signup-email-display"></span>
                    <input type="text" id="email" name="email" autocomplete="email"
                           placeholder="you@example.org" disabled>
                </div>

                <div class="form-element">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" autocomplete="name" placeholder="Jane Doe">
                </div>

                <div class="form-element">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" autocomplete="new-password"
                           placeholder="Password">
                </div>

                <div class="form-element">
                    <label for="confirm-password">Confirm Password:</label>
                    <input type="password" id="confirm-password" name="confirm-password" autocomplete="new-password"
                           placeholder="Confirm Password">
                </div>

                <div class="split-equal">
                    <button type="button">Back</button>
                    <button class="danger" type="reset">Reset</button>
                    <button class="primary" type="submit" id="signup-button">Sign up</button>
                </div>
            </fieldset>
            <input type="hidden" name="csrf-token" value="<?= htmlspecialchars($vm->CSRFToken) ?>">
        </form>
    </section>
</main>

<dialog closedby="any" id="error-dialog">
    <p class="error-description">
        <output></output>
    </p>
    <button autofocus commandfor="error-dialog" command="close">Close</button>
</dialog>
