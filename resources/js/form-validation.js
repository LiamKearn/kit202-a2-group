'use strict';

// IIFE, now there are no complaints about global variables 🥳
(() => {
    /**
     * Assumption is made that there is only one form on any page that includes this
     * for now.
     *
     * @type {HTMLFormElement[]}
     */
    const forms = Array.from(document.querySelectorAll('form'));

    const formGetNamedElement = (form, name) => form.querySelector(`[name="${name}"]`);

    /**
     * @typedef {Object} ValidationResult
     * @property {boolean} isValid - Indicates if the validation was successful.
     * @property {string?} errorMessage - Optional error message if validation fails.
     */

    const countDigitsInString = str => Array.from(str).reduce((acc, c) => acc + ((c.charCodeAt(0) >= 48 && c.charCodeAt(0) <= 57) ? 1 : 0), 0);

    // Asking us to validate an email is kind of insane. This is a "learning effort"
    // Classic: https://en.wikipedia.org/wiki/Email_address#Examples
    // "only way to validate an email is to send an email"
    /**
     * @type {(value: string) => ValidationResult}
     */
    const emailValidator = value => {
        if (value.trim() === '') return {
            isValid: false,
            errorMessage: 'Email cannot be empty',
        };

        if (!/^([\w-]+(?:\.[\w-]+)*)@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$/.test(value)) return {
            isValid: false,
            errorMessage: 'Please enter a valid email address',
        };

        return {
            isValid: true,
        };
    };

    /**
     * @type {Set<string>}
     */
    const bannedPasswordList = new Set([
        'password',
        '12345678',
        'qwertyqwerty',
        'password1',
        'abcdefgh',
    ]);

    /**
     * @type {Map<string, (value: FormDataEntryValue) => ValidationResult>}
     */
    const validators = new Map([
        ['email', emailValidator],

        ['name', value => {
            if (value.trim() === '') return {
                isValid: false,
                errorMessage: 'Please enter your name',
            };

            return {
                isValid: true,
            };
        }],

        ['signin-email', value => {
            if (!emailValidator(value).isValid) return {
                isValid: false,
                errorMessage: 'You need to enter a valid email',
            };

            if (value.trim() === '') return {
                isValid: false,
                errorMessage: 'Email cannot be empty',
            };

            return {
                isValid: true,
            };
        }],

        ['signin-password', value => {
            if (value.trim() === '') return {
                isValid: false,
                errorMessage: 'Password cannot be empty',
            };

            return {
                isValid: true,
            };
        }],

        ['password', value => {
            if (value.trim() === '') return {
                isValid: false,
                errorMessage: 'Password cannot be empty',
            };

            if (bannedPasswordList.has(value)) return {
                isValid: false,
                errorMessage: 'Choose a less common password',
            };

            if (value.length < 8) return {
                isValid: false,
                errorMessage: 'Password must be at least 8 characters long',
            };

            if (countDigitsInString(value) < 3) return {
                isValid: false,
                errorMessage: 'Password must contain at least 3 digits',
            };

            if (!/[A-Z]/.test(value)) return {
                isValid: false,
                errorMessage: 'Password must contain at least 1 uppercase letter',
            };

            if (!/[a-z]/.test(value)) return {
                isValid: false,
                errorMessage: 'Password must contain at least 1 lowercase letter',
            };

            if (!/[!@#$%^&*(),.?":{}|<>]/.test(value)) return {
                isValid: false,
                errorMessage: 'Password must contain at least 1 special character',
            };

            return {
                isValid: true,
            };
        }],

        ['confirm-password', (value, form) => {
            const passwordValue = formGetNamedElement(form, 'password').value;


            if (value.trim() === '') return {
                isValid: false,
                errorMessage: 'Please confirm your password',
            };

            if (passwordValue !== value) return {
                isValid: false,
                errorMessage: 'Passwords do not match',
            };

            return {
                isValid: true,
            };
        }],

        ['headline', value => {
            if (value.trim() === '') return {
                isValid: false,
                errorMessage: 'A headline is required for every story',
            };

            if (value.length > 120) return {
                isValid: false,
                errorMessage: 'Headline must be less than 120 characters',
            };

            return {
                isValid: true,
            };
        }],

        ['subhead', value => {
            if (value.trim() === '') return {
                isValid: false,
                errorMessage: 'A subhead is required for every story',
            };

            if (value.length > 200) return {
                isValid: false,
                errorMessage: 'Subhead must be less than 200 characters',
            };

            return {
                isValid: true,
            };
        }],

        // The specification in the assignment isn't actually explicit about
        // what format tags are in, assuming CSV but for now we're only
        // going to validate empty.
        ['tags', value => {
            if (value.trim() === '') return {
                isValid: false,
                errorMessage: 'At least one tag is required for every story',
            };

            return {
                isValid: true,
            };
        }],

        ['content', value => {
            if (value.trim() === '') return {
                isValid: false,
                errorMessage: 'Content cannot be empty',
            };

            return {
                isValid: true,
            };
        }],
    ]);

    /**
     * Find a declared validator for the given form entry, if one exists, and validate the value.
     * If no validator exists, we assume the entry is valid.
     *
     * @param {string} key
     * @param {FormDataEntryValue} value
     * @param {HTMLFormElement} form
     * @returns {ValidationResult}
     */
    const validateFormEntry = (key, value, form) => validators.has(key)
        ? validators.get(key)(value, form)
        : true;

    /**
     * Validates a form element against its corresponding validator, if one exists, and updates the UI accordingly.
     *
     * @param {HTMLFormElement} form
     * @param {HTMLElement} formElement
     * @param {[string, FormDataEntryValue]} entry
     * @returns {Boolean}
     */
    function checkFormElementValidity(form, formElement, [key, value]) {
        // Clear any existing error
        formElement.parentNode.querySelector('.error-message')?.remove();
        formElement.classList.remove('form-element-in-error');

        const validationResult = validateFormEntry(key, value, form);

        // If invalid, enter an error state in the UI
        if (!validationResult.isValid) {
            errorForFormElement(formElement, validationResult.errorMessage);
            formElement.classList.add('form-element-in-error');
        }

        return validationResult.isValid;
    }


    /**
     * Handles resetting the form visually, we let the event propagate to the
     * default type="reset" handler which will handle the values for us.
     *
     * @this {HTMLFormElement}
     */
    function handleFormReset() {
        this.querySelectorAll('.error-message').forEach(errorElement => errorElement.remove());
        this.querySelectorAll('.form-element-in-error').forEach(element => element.classList.remove('form-element-in-error'));
    }

    /**
     * Handles form validation, validating each form entry and displaying errors if necessary, stops propagation if failed
     *
     * @this {HTMLFormElement}
     * @param {SubmitEvent} event
     */
    function validateForm(event) {
        const formData = new FormData(this);

        let isValid = true;

        for (const [key, value] of formData.entries()) {
            if (key === 'csrf-token') continue;
            const formElement = formGetNamedElement(this, key);

            if (!formElement) {
                console.error(`No form element found for key "${key}"`);
                isValid = false;
                continue;
            }

            if (!checkFormElementValidity(this, formElement, [key, value])) {
                isValid = false;
            }
        }

        if (!isValid) {
            event.preventDefault();
            event.stopImmediatePropagation();
        }
    }

    /**
     * @this {HTMLFormElement}
     * @param {ChangeEvent} event
     */
    function handleFormChange(event) {
        const target = event.target;
        if (!validators.has(target.name)) {
            return;
        }

        checkFormElementValidity(this, target, [target.name, target.value]);
    }

    function errorForFormElement(element, message) {
        const parent = element.parentElement;
        const errorElement = document.createElement('span');
        errorElement.classList.add('error-message');
        errorElement.textContent = message;

        parent.querySelector('.error-message')?.remove();
        parent.appendChild(errorElement);
    }

    for (const form of forms) {
        form.addEventListener('change', handleFormChange.bind(form));
        form.addEventListener('submit', validateForm.bind(form));
        form.addEventListener('reset', handleFormReset.bind(form));
    }
})();
