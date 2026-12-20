<?php declare(strict_types=1);

// This file is analysed by Psalm, PHPStan and Mago they are all configured to
// complain if "suppress" annotations are useless so that we know that those
// invalid examples need their "ignore" annotations.
// Annotation with 🙈 are for Psalm / PHPStan / Mago false positives.
// Annotation with 🫥 marks a tool's blind spot: it fails to report an issue on this line that other tools detect.
// The other annotations - with 🎯 - are expected issues that Psalm / PHPStan / Mago should detect.

namespace TH\Maybe\Tests\TypeHinting\option;

use TH\Maybe\Option;
use TH\Maybe\Tests\TypeHinting\option as here;

// 🫥 phpstan: blind spot — no missing-return check; psalm & mago both flag it (psalm as "not all code paths end in a return")
// @mago-expect analysis:missing-return-statement 🎯
/**
 * @param Option<string> $option
 * @throws \RuntimeException
 * @psalm-suppress InvalidReturnType
 */
function test_generic_type(Option $option): int
{
    /** @psalm-suppress RedundantConditionGivenDocblockType 🎯 */
    // @mago-expect analysis:redundant-condition-given-docblock-type 🎯
    // @phpstan-ignore-next-line 🎯 Call to function is_string() with string will always evaluate to true.
    if (\is_string($option->unwrap())) {
        // @mago-expect analysis:invalid-return-statement 🎯
        /**
         * @psalm-suppress InvalidReturnStatement,RedundantCondition 🎯
         */
        // @phpstan-ignore-next-line 🎯 Function test_generic_type() should return int but returns string.
        return $option->unwrap();
    }
}

/**
 * @param Option<int> $option
 */
function test_is_some(Option $option): int
{
    if ($option->isSome()) {
        // 🫥 phpstan & mago: blind spot — they miss the RedundantCondition psalm catches (the unwrap() assert repeats the already-known Some type)
        /**
         * @psalm-suppress MissingThrowsDocblock 🙈 https://github.com/vimeo/psalm/issues/2912
         * @psalm-suppress RedundantCondition 🎯
         */
        return $option->unwrap();
    }

    // @mago-expect analysis:impossible-type-comparison 🎯
    // @mago-expect analysis:never-return 🎯
    /** @psalm-suppress NoValue,MissingThrowsDocblock 🎯 */
    // @phpstan-ignore-next-line 🎯 Function test_is_some() throws checked exception RuntimeException but it's missing from the PHPDoc @throws tag.
    return $option->unwrap();
}

/**
 * @param Option<int> $option
 */
function test_is_none(Option $option): int
{
    if ($option->isNone()) {
        // 🫥 phpstan: blind spot — misses that this return is dead code (psalm NoValue & mago never-return both flag it)
        // @mago-expect analysis:impossible-type-comparison 🎯
        // @mago-expect analysis:never-return 🎯
        /** @psalm-suppress NoValue,TypeDoesNotContainType,MissingThrowsDocblock 🎯 */
        // @phpstan-ignore-next-line 🎯 Function test_is_none() throws checked exception RuntimeException but it's missing from the PHPDoc @throws tag.
        return $option->unwrap();
    }

    // 🫥 phpstan & psalm & mago: blind spot — none of them catch the redundant assertion (unwrap()'s assert repeats the narrowed Some type)
    /** @psalm-suppress MissingThrowsDocblock 🙈 */
    return $option->unwrap();
}

/**
 * @param Option<int> $option
 */
function test_instanceof_some(Option $option): int
{
    if ($option instanceof Option\Some) {
        // 🫥 phpstan & mago: blind spot — they miss the RedundantCondition psalm catches (Some<int>&Option<int> is always Some<int>)
        /**
         * @psalm-suppress MissingThrowsDocblock 🙈 https://github.com/vimeo/psalm/issues/2912
         * @psalm-suppress RedundantCondition 🎯
         */
        // @phpstan-ignore-next-line 🙈 phpstan cannot bind Some's template T through the Option<int>&Some intersection, so it infers mixed (psalm resolves int via unwrap()'s @return T)
        return $option->unwrap();
    }

    // 🫥 mago: misses that this return is dead code ($option narrowed to None ⇒ unwrap() throws) — psalm/phpstan both flag this line
    /** @psalm-suppress MissingThrowsDocblock 🎯 */
    // @phpstan-ignore-next-line 🎯 Function test_instanceof_some() throws checked exception RuntimeException but it's missing from the PHPDoc @throws tag.
    return $option->unwrap();
}

/**
 * @param Option<int> $option
 */
function test_instanceof_none(Option $option): int
{
    if ($option instanceof Option\None) {
        // @mago-expect analysis:docblock-type-contradiction 🎯
        // @mago-expect analysis:never-return 🎯
        /** @psalm-suppress NoValue,MissingThrowsDocblock,TypeDoesNotContainType 🎯 */
        // @phpstan-ignore-next-line 🎯 Function test_instanceof_none() throws checked exception RuntimeException but it's missing from the PHPDoc @throws tag.
        return $option->unwrap();
    }

    /** @psalm-suppress MissingThrowsDocblock 🙈 */
    // @phpstan-ignore-next-line 🙈 Function test_instanceof_none() throws checked exception RuntimeException but it's missing from the PHPDoc @throws tag.
    return $option->unwrap();
}

function test_call_a_function_with_none(): void
{
    here\test_is_none(Option\none());
}

function test_call_a_function_with_some(): void
{
    here\test_is_none(Option\some(1));

    // @mago-expect analysis:possibly-invalid-argument 🎯
    /** @psalm-suppress InvalidArgument 🎯 */
    // @phpstan-ignore-next-line 🎯 Parameter #1 $option of function TH\Maybe\Tests\TypeHinting\option\test_is_none expects TH\Maybe\Option<int>, TH\Maybe\Option\Some<string> given.
    here\test_is_none(Option\some('1'));
}

/**
 * @return Option<int|false>
 */
function test_from_value_is_some(): Option
{
    return Option\fromValue(\strpos(haystack: 'fruits', needle: 'u'), isSome: \is_int(...));
}

function test_none_value_and_is_some_never_returns(): void
{
    Option\fromValue(1, noneValue: 0, isSome: \is_int(...));

    // @mago-expect analysis:unevaluated-code 🎯
    /** @psalm-suppress UnevaluatedCode 🎯 Expressions after return/throw/continue */
    // @phpstan-ignore-next-line 🎯 Unreachable statement - code above always terminates.
    echo 'unreachable';
}

/**
 * @return Option<string>
 */
function test_ify_return_type(): Option
{
    return Option\ify(\strtolower(...))('FRUITS');
}

/**
 * @return Option<int>
 * @psalm-suppress InvalidReturnType 🎯
 */
function test_ify_wrong_return_type(): Option
{
    // @mago-expect analysis:invalid-return-statement 🎯
    /** @psalm-suppress InvalidReturnStatement 🎯 */
    // @phpstan-ignore-next-line 🎯 should return Option<int> but returns Option<string>
    return Option\ify(\strtolower(...))('FRUITS');
}

function test_ify_closure_arguments_are_unchecked(): void
{
    // 🫥 phpstan & psalm & mago: blind spot — the returned closure is `Closure(mixed...)`, so passing an int to `strtolower()` goes unnoticed (https://github.com/phpstan/phpstan/issues/6873, https://github.com/vimeo/psalm/issues/11104)
    Option\ify(\strtolower(...))(42);
}

function test_is_some_wrong_parameter_type(): void
{
    // 🫥 psalm: blind spot — accepts a `Closure(string)` predicate for an int value (phpstan & mago both flag it)
    // @mago-expect analysis:invalid-argument 🎯
    // @phpstan-ignore-next-line 🎯 Parameter $isSome of function TH\Maybe\Option\fromValue expects (callable(1): bool)|null, Closure(string): bool given.
    Option\fromValue(1, isSome: static fn (string $s): bool => $s !== '');
}

function test_is_some_wrong_return_type(): void
{
    // @mago-expect analysis:invalid-argument 🎯
    /** @psalm-suppress InvalidArgument 🎯 */
    // @phpstan-ignore-next-line 🎯 Parameter $isSome of function TH\Maybe\Option\fromValue expects (callable(1): bool)|null, Closure(int): '1' given.
    Option\fromValue(1, isSome: static fn (int $i): string => (string) $i);
}

/**
 * @return Option<int|false>
 */
function test_try_ify_is_some(): Option
{
    return Option\tryIfy(\strpos(...), isSome: \is_int(...))(haystack: 'fruits', needle: 'u');
}

function test_ify_none_value_and_is_some_never_returns(): void
{
    Option\ify(\strpos(...), noneValue: false, isSome: \is_int(...));

    // @mago-expect analysis:unevaluated-code 🎯
    /** @psalm-suppress UnevaluatedCode 🎯 Expressions after return/throw/continue */
    // @phpstan-ignore-next-line 🎯 Unreachable statement - code above always terminates.
    echo 'unreachable';
}

/**
 * @return Option<int>
 */
function test_ify_without_arguments_return_type(int $n): Option
{
    return Option\ify(static fn (): int => $n)();
}

/**
 * @return Option<string>
 */
function test_try_ify_return_type(): Option
{
    return Option\tryIfy(\strtolower(...))('FRUITS');
}

/**
 * @return Option<int>
 * @psalm-suppress InvalidReturnType 🎯
 */
function test_try_ify_wrong_return_type(): Option
{
    // @mago-expect analysis:invalid-return-statement 🎯
    /** @psalm-suppress InvalidReturnStatement 🎯 */
    // @phpstan-ignore-next-line 🎯 should return Option<int> but returns Option<string>
    return Option\tryIfy(\strtolower(...))('FRUITS');
}

/**
 * @return Option<string>
 */
function test_ify_variadic_and_optional_parameters(): Option
{
    return Option\ify(static fn (string $glue = ',', string ...$pieces): string => \implode($glue, $pieces))('-', 'a', 'b');
}

/**
 * @return Option<int>
 */
function test_ify_five_required_parameters(): Option
{
    return Option\ify(static fn (int $a, int $b, int $c, int $d, int $e): int => $a + $b + $c + $d + $e)(1, 2, 3, 4, 5);
}

/**
 * @return Option<int>
 */
function test_ify_six_required_parameters(): Option
{
    // `$callback` is typed as a union of `callable(never, …):U` up to 5 parameters (see `Option\ify()`)
    // @mago-expect lint:excessive-parameter-list 🎯 mago's linter also caps parameter lists at 5
    // @mago-expect analysis:invalid-argument 🙈 callbacks with more than 5 required parameters are rejected
    /** @psalm-suppress InvalidArgument 🙈 callbacks with more than 5 required parameters are rejected */
    // @phpstan-ignore-next-line 🙈 callbacks with more than 5 required parameters are rejected
    return Option\ify(static fn (int $a, int $b, int $c, int $d, int $e, int $f): int => $a + $b + $c + $d + $e + $f)(
        1,
        2,
        3,
        4,
        5,
        6,
    );
}

/**
 * An explicit `null` `$noneValue` is indistinguishable from the default: no `never` here.
 *
 * @return Option<int>
 */
function test_explicit_null_none_value_and_is_some(): Option
{
    return Option\fromValue(1, noneValue: null, isSome: \is_int(...));
}
