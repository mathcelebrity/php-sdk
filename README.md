# MathCelebrity PHP SDK

Solve math problems with step-by-step solutions, and generate quizzes and practice problems, from PHP. This is the official client for the [MathCelebrity math solver API](https://github.com/mathcelebrity/api).

[API documentation](https://www.mathcelebrity.com/apidocs.php) · [API release notes](https://api.mathcelebrity.com/release-notes.php)

Needs PHP 7.4 or newer with the cURL extension.

## Install

Download this repository and load one file:

```php
require_once 'php-sdk/Mathcelebrity.php';
```

With Composer, until a numbered release is on Packagist:

```bash
composer config repositories.mathcelebrity vcs https://github.com/mathcelebrity/php-sdk
composer require mathcelebrity/sdk:dev-main
```

With Composer the classes are in the `MathCelebrity` namespace: `use MathCelebrity\MathCelebrityAPI;`

## Use it with an API key

```php
$api = new MathCelebrityAPI("YOUR_API_KEY");
$result = $api->solve("2x + 5 = 15");
```

| Permission | Methods |
|---|---|
| `math:solve` | `solve(problem)`, `solution(problem)`, `random($filters)` |
| `math:read` | `define(word)`, `subjects()`, `calculators()` |
| `quiz:generate` | `quiz()`, `quizQuestions(calculatorId, count)` |
| `puzzle:generate` | `sudoku()`, `anagram()` |
| `catalog:read` | `products()` |

An API key can use all of them. An app connected with OAuth can use the ones it was given permission for.

## Practice problems

`random()` returns one practice problem with its standards, common mistakes and a link to the worked solution. All filters are optional.

```php
$practice = $api->random(['topic' => 'ratio', 'grade' => '6']);
echo $practice['random_problem'], ' ', $practice['solution_url'];
```

- `topic`: one or a few simple words, such as `ratio`
- `grade`: `K`, `1` to `12`, `high school` or `college`
- `difficulty`: `beginner`, `intermediate` or `advanced`
- `standard`: a Common Core, TEKS, BEST, CES or SOL code, or its start, such as `6.RP`

When nothing fits, the reply has `error_code` 404 and an `error` message. A wrong value gives `error_code` 422.

## Connect a member with OAuth 2.0

Use OAuth when your app works for other people. They sign in at MathCelebrity and agree, and your app never sees their password or an API key.
[Register your app](https://www.mathcelebrity.com/developer-apps.php) first. It works for your own account at once, and for other people after MathCelebrity has reviewed it.

```php
$oauth = new MathCelebrityOAuth($clientId, $clientSecret, $redirectUri); // null as the secret for apps without a server

// 1. Keep state and codeVerifier in the session, then send the person to the url
$_SESSION['mc'] = $oauth->authorizationUrl(['math:solve', 'math:read']);
header('Location: ' . $_SESSION['mc']['url']);

// 2. On your return address
$tokens = $oauth->exchange($_GET, $_SESSION['mc']['state'], $_SESSION['mc']['codeVerifier']);
$api = new MathCelebrityAPI($tokens['access_token']);

// 3. Later
$newer = $oauth->refresh($tokens['refresh_token']);
$oauth->revoke($newer['refresh_token']); // ends the connection
```

- An access token works for 10 minutes. You get a refresh token only if your app was registered to stay connected.
- A refresh token works once. Save the new one before you use the new access token, and never refresh twice at the same time.
- After `invalid_grant`, send the person through the connection again.
- Never put a client secret or an API key in a browser, mobile or desktop app.

A complete page is in [example-oauth.php](example-oauth.php).

## Errors

A refused call throws `MathCelebrityException`: `getCode()` is the HTTP status, and it has `$error`, `$body` and, after a 429, `$retryAfter` in seconds.

Some older endpoints answer a missing or unreadable problem with HTTP 200 and an `error_code` in the reply, so check for that too.

## More

There are also SDKs for [JavaScript](https://github.com/mathcelebrity/js-sdk) and [Python](https://github.com/mathcelebrity/python-sdk). AI assistants can connect to the [MCP server](https://github.com/mathcelebrity/api#mcp-server-for-ai-assistants).

## How to cite

Use the details in [CITATION.cff](CITATION.cff), or "Cite this repository" in the About box on GitHub. There is no tagged release yet, so give the commit that you used.

## License

[MIT](LICENSE)
