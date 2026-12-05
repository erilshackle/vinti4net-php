<?php

declare(strict_types=1);

$root = dirname(__DIR__);

function runGit(string $root, array $arguments): string
{
    $command = 'git -C ' . escapeshellarg($root) . ' ' . implode(' ', array_map('escapeshellarg', $arguments));
    exec($command . ' 2>NUL', $output, $exitCode);
    if ($exitCode !== 0) {
        throw new RuntimeException('Git command failed: ' . $command);
    }
    return implode("\n", $output);
}

function normalizeVersion(string $tag): string
{
    return ltrim($tag, 'v');
}

function versionCompare(string $left, string $right): int
{
    return version_compare(normalizeVersion($left), normalizeVersion($right));
}

function gitTagFiles(string $root, string $tag): array
{
    $files = runGit($root, ['ls-tree', '-r', '--name-only', $tag, 'src']);
    $result = [];
    foreach (array_filter(array_map('trim', explode("\n", $files))) as $file) {
        if (str_ends_with($file, '.php')) {
            $result[$file] = runGit($root, ['show', $tag . ':' . $file]);
        }
    }
    return $result;
}

function extractApi(array $files): array
{
    $api = [];

    foreach ($files as $source) {
        $tokens = token_get_all($source);
        $namespace = '';
        $currentClass = null;
        $braceDepth = 0;
        $classDepth = null;
        $expectClassBrace = false;
        $publicPending = false;
        $previousId = null;

        for ($index = 0, $count = count($tokens); $index < $count; $index++) {
            $token = $tokens[$index];
            $id = is_array($token) ? $token[0] : null;
            $text = is_array($token) ? $token[1] : $token;

            if ($id === T_NAMESPACE) {
                $namespace = '';
                for ($cursor = $index + 1; $cursor < $count; $cursor++) {
                    $part = $tokens[$cursor];
                    $partId = is_array($part) ? $part[0] : null;
                    $partText = is_array($part) ? $part[1] : $part;
                    if ($partText === ';' || $partText === '{') {
                        break;
                    }
                    if ($partId !== T_WHITESPACE) {
                        $namespace .= $partText;
                    }
                }
                $namespace = trim($namespace);
                continue;
            }

            if (in_array($id, [T_CLASS, T_INTERFACE, T_TRAIT, T_ENUM], true)) {
                if ($id === T_CLASS && in_array($previousId, [T_DOUBLE_COLON, T_NEW], true)) {
                    $previousId = $id;
                    continue;
                }
                $kind = match ($id) {
                    T_INTERFACE => 'interface',
                    T_TRAIT => 'trait',
                    T_ENUM => 'enum',
                    default => 'class',
                };
                for ($cursor = $index + 1; $cursor < $count; $cursor++) {
                    $part = $tokens[$cursor];
                    $partId = is_array($part) ? $part[0] : null;
                    $partText = is_array($part) ? $part[1] : $part;
                    if (is_array($part) && $partId === T_STRING) {
                        $validDeclaration = false;
                        for ($nextCursor = $cursor + 1; $nextCursor < $count; $nextCursor++) {
                            $nextPart = $tokens[$nextCursor];
                            $nextId = is_array($nextPart) ? $nextPart[0] : null;
                            $nextText = is_array($nextPart) ? $nextPart[1] : $nextPart;
                            if ($nextId === T_WHITESPACE || $nextId === T_COMMENT || $nextId === T_DOC_COMMENT) {
                                continue;
                            }
                            $validDeclaration = in_array($nextText, ['{', 'extends', 'implements', ':'], true);
                            break;
                        }
                        if (!$validDeclaration) {
                            break;
                        }
                        $shortName = $partText;
                        $name = ($namespace !== '' ? $namespace . '\\' : '') . $shortName;
                        $api[$name] = $api[$name] ?? ['kind' => $kind, 'methods' => [], 'properties' => [], 'constants' => []];
                        $currentClass = $name;
                        $expectClassBrace = true;
                        break;
                    }
                }
                continue;
            }

            if ($text === '{') {
                $braceDepth++;
                if ($expectClassBrace && $currentClass !== null) {
                    $classDepth = $braceDepth;
                    $expectClassBrace = false;
                }
                continue;
            }

            if ($text === '}') {
                if ($currentClass !== null && $classDepth !== null && $braceDepth === $classDepth) {
                    $currentClass = null;
                    $classDepth = null;
                }
                $braceDepth = max(0, $braceDepth - 1);
                continue;
            }

            if ($currentClass === null) {
                continue;
            }

            if ($id === T_PUBLIC) {
                $publicPending = true;
                continue;
            }

            if (!$publicPending) {
                continue;
            }

            if ($id === T_CONST) {
                for ($cursor = $index + 1; $cursor < $count; $cursor++) {
                    $part = $tokens[$cursor];
                    $partId = is_array($part) ? $part[0] : null;
                    $partText = is_array($part) ? $part[1] : $part;
                    if (is_array($part) && $partId === T_STRING) {
                        $api[$currentClass]['constants'][$partText] = true;
                        break;
                    }
                    if ($partText === ';') {
                        break;
                    }
                }
                $publicPending = false;
                continue;
            }

            if ($id === T_FUNCTION) {
                $methodName = '';
                $parameters = '';
                $returnType = '';

                for ($cursor = $index + 1; $cursor < $count; $cursor++) {
                    $part = $tokens[$cursor];
                    $partId = is_array($part) ? $part[0] : null;
                    $partText = is_array($part) ? $part[1] : $part;
                    if ($methodName === '' && is_array($part) && $partId === T_STRING) {
                        $methodName = $partText;
                    }
                    if ($partText === '(') {
                        $parameterDepth = 1;
                        for ($parameterCursor = $cursor + 1; $parameterCursor < $count; $parameterCursor++) {
                            $parameterPart = $tokens[$parameterCursor];
                            $parameterText = is_array($parameterPart) ? $parameterPart[1] : $parameterPart;
                            if ($parameterText === '(') {
                                $parameterDepth++;
                            } elseif ($parameterText === ')') {
                                $parameterDepth--;
                                if ($parameterDepth === 0) {
                                    $parameters = trim(preg_replace('/\s+/', ' ', $parameters));
                                    $parameters = rtrim($parameters, " ,");
                                    $cursor = $parameterCursor;
                                    break;
                                }
                            } elseif (is_array($parameterPart) && $parameterPart[0] === T_WHITESPACE) {
                                $parameters .= ' ';
                            } elseif (is_array($parameterPart) && in_array($parameterPart[0], [T_PUBLIC, T_PROTECTED, T_PRIVATE, T_READONLY], true)) {
                                continue;
                            } elseif (!is_array($parameterPart) || !in_array($parameterPart[0], [T_COMMENT, T_DOC_COMMENT], true)) {
                                $parameters .= $parameterText;
                            }
                        }

                        for ($returnCursor = $cursor + 1; $returnCursor < $count; $returnCursor++) {
                            $returnPart = $tokens[$returnCursor];
                            $returnText = is_array($returnPart) ? $returnPart[1] : $returnPart;
                            if ($returnText === '{' || $returnText === ';') {
                                break;
                            }
                            if (!is_array($returnPart) || !in_array($returnPart[0], [T_COMMENT, T_DOC_COMMENT, T_WHITESPACE], true)) {
                                $returnType .= $returnText;
                            }
                        }
                        $returnType = trim(preg_replace('/\s+/', ' ', $returnType));
                        break;
                    }
                }

                if ($methodName !== '') {
                    $api[$currentClass]['methods'][$methodName . '(' . $parameters . ')'] = $returnType;
                }
                $publicPending = false;
                continue;
            }

            if ($id === T_VARIABLE) {
                $api[$currentClass]['properties'][ltrim($text, '$')] = true;
                $publicPending = false;
            } elseif ($text === ';' || $text === '{') {
                $publicPending = false;
            }

            if ($id !== null && $id !== T_WHITESPACE && $id !== T_COMMENT && $id !== T_DOC_COMMENT) {
                $previousId = $id;
            } elseif ($id === null && trim($text) !== '') {
                $previousId = null;
            }
        }
    }

    ksort($api);
    return $api;
}

function formatMember(string $name, string $kind): string
{
    return '`' . str_replace('|', '\\|', $name) . '`';
}

function escapeTable(string $value): string
{
    return str_replace(['|', "\n"], ['\\|', ' '], trim($value));
}

$tagsOutput = runGit($root, ['tag', '--sort=version:refname']);
$tags = array_values(array_filter(array_map('trim', explode("\n", $tagsOutput))));

$unique = [];
foreach ($tags as $tag) {
    $version = normalizeVersion($tag);
    if (preg_match('/^\d+\.\d+\.\d+$/', $version)) {
        $unique[$version] = $tag;
    }
}
uksort($unique, 'versionCompare');

$sections = [];
$previousVersion = null;
$previousTag = null;
$previousApi = [];

foreach ($unique as $version => $tag) {
    $api = extractApi(gitTagFiles($root, $tag));

    if ($previousTag !== null) {
        $addedClasses = array_diff(array_keys($api), array_keys($previousApi));
        $removedClasses = array_diff(array_keys($previousApi), array_keys($api));

        $addedMethods = [];
        $removedMethods = [];
        $changedMethods = [];
        $changedSignatures = [];
        $addedProperties = [];
        $removedProperties = [];
        $addedConstants = [];
        $removedConstants = [];

        foreach ($api as $className => $member) {
            if (!isset($previousApi[$className])) {
                continue;
            }

            $oldSignaturesByName = [];
            foreach (array_keys($previousApi[$className]['methods']) as $signature) {
                $name = substr($signature, 0, strpos($signature, '('));
                $oldSignaturesByName[$name][] = $signature;
            }

            $newSignaturesByName = [];
            foreach (array_keys($member['methods']) as $signature) {
                $name = substr($signature, 0, strpos($signature, '('));
                $newSignaturesByName[$name][] = $signature;
            }

            foreach (array_diff(array_keys($newSignaturesByName), array_keys($oldSignaturesByName)) as $name) {
                foreach ($newSignaturesByName[$name] as $signature) {
                    $addedMethods[] = $className . '::' . $signature;
                }
            }
            foreach (array_diff(array_keys($oldSignaturesByName), array_keys($newSignaturesByName)) as $name) {
                foreach ($oldSignaturesByName[$name] as $signature) {
                    $removedMethods[] = $className . '::' . $signature;
                }
            }
            foreach (array_intersect(array_keys($oldSignaturesByName), array_keys($newSignaturesByName)) as $name) {
                $oldSignatures = array_diff($oldSignaturesByName[$name], $newSignaturesByName[$name]);
                $newSignatures = array_diff($newSignaturesByName[$name], $oldSignaturesByName[$name]);
                if ($oldSignatures !== [] || $newSignatures !== []) {
                    $changedSignatures[] = '~ method ' . $className . '::'
                        . implode(' OR ', $oldSignatures)
                        . ' → '
                        . implode(' OR ', $newSignatures);
                }
            }
            foreach (array_intersect(array_keys($member['methods']), array_keys($previousApi[$className]['methods'])) as $method) {
                $oldReturn = $previousApi[$className]['methods'][$method];
                $newReturn = $member['methods'][$method];
                if ($oldReturn !== $newReturn) {
                    $changedMethods[] = $className . '::' . $method . ' (' . ($oldReturn ?: 'sem retorno declarado') . ' → ' . ($newReturn ?: 'sem retorno declarado') . ')';
                }
            }

            foreach (array_diff(array_keys($member['properties']), array_keys($previousApi[$className]['properties'])) as $property) {
                $addedProperties[] = $className . '::$' . $property;
            }
            foreach (array_diff(array_keys($previousApi[$className]['properties']), array_keys($member['properties'])) as $property) {
                $removedProperties[] = $className . '::$' . $property;
            }
            foreach (array_diff(array_keys($member['constants']), array_keys($previousApi[$className]['constants'])) as $constant) {
                $addedConstants[] = $className . '::' . $constant;
            }
            foreach (array_diff(array_keys($previousApi[$className]['constants']), array_keys($member['constants'])) as $constant) {
                $removedConstants[] = $className . '::' . $constant;
            }
        }

        sort($addedClasses);
        sort($removedClasses);
        sort($addedMethods);
        sort($removedMethods);
        sort($changedMethods);
        sort($changedSignatures);
        sort($addedProperties);
        sort($removedProperties);
        sort($addedConstants);
        sort($removedConstants);

        $section = [
            '## ' . $previousVersion . ' → ' . $version,
            '',
            '[Ver diff no GitHub](https://github.com/erilshackle/vinti4net-php/compare/' . rawurlencode($previousTag) . '...' . rawurlencode($tag) . ')',
            '',
        ];

        $diffLines = [];

        foreach ($removedClasses as $item) {
            $diffLines[] = '- class ' . $item;
        }
        foreach ($addedClasses as $item) {
            $diffLines[] = '+ class ' . $item;
        }
        foreach ($removedConstants as $item) {
            $diffLines[] = '- const ' . $item;
        }
        foreach ($addedConstants as $item) {
            $diffLines[] = '+ const ' . $item;
        }
        foreach ($removedProperties as $item) {
            $diffLines[] = '- property ' . $item;
        }
        foreach ($addedProperties as $item) {
            $diffLines[] = '+ property ' . $item;
        }
        foreach ($removedMethods as $item) {
            $diffLines[] = '- method ' . $item;
        }
        foreach ($addedMethods as $item) {
            $diffLines[] = '+ method ' . $item;
        }
        foreach ($changedMethods as $item) {
            $diffLines[] = '~ method ' . $item;
        }
        foreach ($changedSignatures as $item) {
            $diffLines[] = $item;
        }

        if ($diffLines !== []) {
            $section[] = '```diff';
            $section[] = implode("\n", $diffLines);
            $section[] = '```';
            $section[] = '';
            $sections[] = implode("\n", $section);
        }
    }

    $previousVersion = $version;
    $previousTag = $tag;
    $previousApi = $api;
}

$output = <<<'MD'
# Changelog da API pública

Compara a API pública de `src/` entre releases. É gerado pelo histórico Git e mostra classes, métodos, propriedades e constantes adicionados ou removidos.

Versões sem alterações públicas são omitidas. Os métodos são comparados por nome e assinatura.

MD;
$output .= implode("\n\n", array_reverse($sections));

file_put_contents($root . '/docs/api-changelog.md', $output);

$json = [
    'generated_from_tags' => array_keys($unique),
    'versions' => [],
];
foreach ($unique as $version => $tag) {
    $json['versions'][$version] = extractApi(gitTagFiles($root, $tag));
}
file_put_contents($root . '/docs/api-changelog.json', json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n");

echo 'Generated docs/api-changelog.md and docs/api-changelog.json' . "\n";
