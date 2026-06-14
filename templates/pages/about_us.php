<?php
declare(strict_types=1);
defined('INTERNAL') || die;
/** @noinspection PhpFullyQualifiedNameUsageInspection */
/** @var \Magnesium\ViewModel\Page\AboutUsViewModel $vm */
?>
<main id="about">
    <h1>About Us</h1>
    <p>
        We are Liam Kearney (111111), Tianci Lu (111111), and Max Burgess (111111)
    </p>
    <p>
        Our site, MAGnesium, is themed to cover science stories with a specific focus upon geology. We chose this
        theme mostly at random, we chose the name because it is a <em>hilarious</em> pun on "magnesium" and
        "magazine".
    </p>
    <h2>Default Account Information</h2>
    <table>
        <thead>
        <tr>
            <th>Role</th>
            <th>Email</th>
            <th>Password</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>Contributor</td>
            <td>admin@example.com</td>
            <td rowspan="2">Ab123456!</td>
        </tr>
        <tr>
            <td>Subscriber</td>
            <td>reader@example.com</td>
        </tr>
        </tbody>
    </table>
    <h2>HD Extensions</h2>
    <ol>
        <li>Authentication flow which automatically directs users to sign up or sign in based on their entered email.
            Similar to microsoft login etc.
        </li>
        <li>Tag selection which autocompletes existing tags while also allowing creation</li>
        <li>Filtering based on a tag that respects the offset using a subquery</li>
        <li>HTML content editing field using contenteditable and <code>document.execCommand</code> APIs</li>
        <li>HTML article support using the new <code>sanitiser</code> API on the frontend which is fed with already
            escaped data.
            You can see a detailed example of this used in past articles called "Nuclear energy is not the best source
            of electricity for Australia".
        </li>
        <li>Rendering of reviews attached to articles works when filtering and entirely hides when there are no
            reviews.
            NOTE: There is no current way to write a review.
        </li>
        <li>Form submissions done with XHR which means they could be easily adapted to allow subsequent entry without a
            full page reload
        </li>
        <li>CSRF Token output to forms and checked on submission</li>
        <li>A simple autoloader implementation with recursive class discovery that avoids nested namespaces</li>
        <li>Compilation of the autoloader into a precomputed trie which only needs lookup (no file discovery) for
            production use.
        </li>
        <li>Extremely consistent formatting, entire group standardised on commited PHPStorm settings.</li>
        <li>Emulating a Front Controller Design pattern via simple requires of index with no further logic and a
            <code>defined('INTERNAL') || die;</code> system used by things like MOODLE
        </li>
        <li>
            MVC design pattern
            <ol>
                <li>HTTP Abstractions</li>
                <li>View Models to simplify logic in templates</li>
                <li>Template rendering system which uses output buffering to ensure that output is not leaked before
                    headers are emitted at the front controller with the <code>HTTPResponse</code> abstraction
                </li>
                <li>Templates can be rendered recursively and can access parent context</li>
            </ol>
        </li>
        <li>
            Application container with dependency injection
            <ol>
                <li>DFS topological sort based dependency solver</li>
                <li>Automatic dependency injection using constructor reflection</li>
                <li>Manual dependencies with attributes</li>
                <li>Ability to ad-hoc inject outside of constructor</li>
                <li>Ability to pass non-managed system as pre-created instances used for the ConfigurationSystem</li>
            </ol>
        </li>
        <li>Some minimal typed modeling of various typed SQL constructs under Query, allows for programmatic and
            recursive where (used by joins and where) and also recursive subqueries as joins without having to deal with
            string manipulation
        </li>
    </ol>

    <h2>Generative AI Assistance</h2>
    <ol>
        <li>I (Max), used Claude and ChatGPT to generate articles (including basic markup, paragraph tags, etc, but
            not styles) for our index.html page.
        </li>
        <li>I (Liam), used PHPStorm ide line completion and one use of chatgpt for date formatting (disclosed in
            devlog)
        </li>
    </ol>

    <h2>
        Development Log
    </h2>

    <?= ($vm->renderChild)($vm->articleListViewModel) ?>

</main>
