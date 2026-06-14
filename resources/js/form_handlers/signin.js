'use strict';

(() => {
    /** @type HTMLElement signInSection */
    const signInSection = document.querySelector('main#signin > section#email-entry');

    /** @type HTMLFormElement signInForm */
    const signInForm = signInSection.querySelector('form');

    /** @type HTMLFieldSetElement signInEmailInputFieldset */
    const signInEmailInputFieldset = signInForm.querySelector('fieldset#email-input');

    /** @type HTMLInputElement signInEmailInput */
    const signInEmailInput = signInForm.querySelector('input[name="signin-email"]');

    /** @type HTMLFieldSetElement signInPasswordInputFieldset */
    const signInPasswordInputFieldset = signInForm.querySelector('fieldset#password-input');

    /** @type HTMLButtonElement signInButton */
    const signInButton = signInForm.querySelector('button[type="submit"]');

    /** @type HTMLButtonElement resetButton */
    const resetButton = signInForm.querySelector('button[type="reset"]');

    /** @type HTMLElement signUpSection */
    const signUpSection = document.querySelector('main#signin > section#signup-info');

    /** @type HTMLFormElement signUpForm */
    const signUpForm = signUpSection.querySelector('form');

    /** @type HTMLButtonElement signUpBackButton */
    const signUpBackButton = signUpSection.querySelector('button[type="button"]');

    /** @type HTMLFieldSetElement signUpFieldset */
    const signUpFieldset = signUpForm.querySelector('fieldset');

    /** @type HTMLSpanElement signUpEmailDisplaySpan */
    const signUpEmailDisplaySpan = signUpForm.querySelector('span#signup-email-display');

    /** @type HTMLSpanElement signInEmailDisplaySpan */
    const signInEmailDisplaySpan = signInForm.querySelector('span#signin-email-display');

    /** @type HTMLInputElement signUpEmailInput */
    const signUpEmailInput = signUpForm.querySelector('input[name="email"]');

    /** @type HTMLDialogElement errorDialog */
    const errorDialog = document.querySelector('dialog#error-dialog');

    /** @type HTMLOutputElement errorOutput */
    const errorOutput = errorDialog.querySelector('p.error-description > output');

    const States = Object.freeze({
        EMAIL_ENTRY: Symbol('emailEntry'),
        PASSWORD_ENTRY: Symbol('passwordEntry'),
        ACCOUNT_CREATION: Symbol('accountCreation'),
    });

    const state = {
        currentState: States.EMAIL_ENTRY,
        transitionCallbacks: new Map([
            [States.EMAIL_ENTRY, new Map([
                [States.PASSWORD_ENTRY, () => {
                    signInEmailDisplaySpan.hidden = false;
                    signInEmailInput.hidden = true;
                    signInEmailDisplaySpan.textContent = signInEmailInput.value;
                    signInEmailInputFieldset.disabled = true;
                    signInPasswordInputFieldset.disabled = false;
                    signInPasswordInputFieldset.hidden = false;
                    signInButton.textContent = 'Sign In';
                }],
                [States.ACCOUNT_CREATION, () => {
                    signUpEmailInput.defaultValue = signInEmailInput.value;
                    signUpEmailDisplaySpan.textContent = signInEmailInput.value;
                    signUpEmailInput.hidden = true;
                    signInSection.hidden = true;
                    signInEmailInputFieldset.disabled = true;
                    signInPasswordInputFieldset.disabled = true;
                    signUpSection.hidden = false;
                    signUpFieldset.disabled = false;
                }],
            ])],
            [States.PASSWORD_ENTRY, new Map([
                [States.EMAIL_ENTRY, () => {
                    signInEmailDisplaySpan.hidden = true;
                    signInEmailInput.hidden = false;
                    signInEmailInputFieldset.disabled = false;
                    signInPasswordInputFieldset.disabled = true;
                    signInPasswordInputFieldset.hidden = true;
                    signInButton.textContent = 'Continue';
                }],
            ])],
            [States.ACCOUNT_CREATION, new Map([
                [States.EMAIL_ENTRY, () => {
                    signUpForm.reset();
                    signUpEmailInput.hidden = false;
                    signInSection.hidden = false;
                    signInEmailInputFieldset.disabled = false;
                    signInPasswordInputFieldset.disabled = true;
                    signUpSection.hidden = true;
                    signUpFieldset.disabled = true;
                }],
            ])],
        ]),
        moveTo: newState => {
            const transition = state.transitionCallbacks.get(state.currentState)?.get(newState) ?? false;
            if (transition === false) {
                return;
            }

            transition();

            state.currentState = newState;
        },
    };

    resetButton.addEventListener('click', state.moveTo.bind(null, States.EMAIL_ENTRY));
    signUpBackButton.addEventListener('click', state.moveTo.bind(null, States.EMAIL_ENTRY));

    signInForm.addEventListener('submit', async event => {
        event.preventDefault();
        errorOutput.value = '';

        const wasDisabled = signInEmailInputFieldset.disabled;
        if (wasDisabled) {
            signInEmailInputFieldset.disabled = false;
        }
        const formData = new FormData(signInForm);
        if (wasDisabled) {
            signInEmailInputFieldset.disabled = true;
        }

        try {
            const response = await fetch(signInForm.action, {
                method: signInForm.method,
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            const responseText = await response.text();

            if (!response.ok) {
                switch (responseText) {
                    case 'password-incorrect': {
                        errorOutput.value = 'Your password was incorrect';
                        break;
                    }
                    case 'no-email': {
                        errorOutput.value = 'Failed to submit email';
                        break;
                    }
                    default: {
                        errorOutput.value = 'There was a client-side error when authenticating you';
                        break;
                    }
                }
                errorDialog.show();
                return;
            }

            switch (responseText) {
                case 'user-exists': {
                    state.moveTo(States.PASSWORD_ENTRY);
                    break;
                }
                case 'user-not-found': {
                    window.alert('We didn\'t find an existing account with your email. Redirecting you to subscribe!');
                    state.moveTo(States.ACCOUNT_CREATION);
                    break;
                }
                case 'ok': {
                    window.location = './';
                    break;
                }
                default: {
                    errorOutput.value = 'There was a server error authenticating you';
                    errorDialog.show();
                    return;
                }
            }
        } catch (error) {
            errorOutput.value = 'There was a network error authenticating you';
            errorDialog.show();
            throw error; // People actually "console.error(error)" javascript devs are truly a different breed stg.
        }
    });
    signUpForm.addEventListener('submit', async event => {
        event.preventDefault();

        signUpEmailInput.disabled = false;
        const formData = new FormData(signUpForm);
        signUpEmailInput.disabled = true;

        try {
            const response = await fetch(signUpForm.action, {
                method: signUpForm.method,
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                switch (await response.text()) {
                    case 'no-email': {
                        errorOutput.value = 'Failed to submit email';
                        break;
                    }
                    case 'no-name': {
                        errorOutput.value = 'Failed to submit name';
                        break;
                    }
                    case 'no-password': {
                        errorOutput.value = 'Failed to submit password';
                        break;
                    }
                    case 'no-confirm-password': {
                        errorOutput.value = 'Failed to submit confirmation password';
                        break;
                    }
                    case 'password-mismatch': {
                        errorOutput.value = 'Submitted mismatching passwords';
                        break;
                    }
                    default: {
                        errorOutput.value = 'There was a server error authenticating you';
                        break;
                    }
                }
                errorDialog.show();
                return;
            }

            state.moveTo(States.EMAIL_ENTRY);
        } catch (error) {
            errorOutput.value = 'There was a network error authenticating you';
            errorDialog.show();
            throw error;
        }
    });
})();