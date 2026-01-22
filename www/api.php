<?php
declare(strict_types=1);
header('Content-Type: application/json');

$DATA_DIR = realpath(__DIR__ . '/../data/users');
if ($DATA_DIR === false) {
    http_response_code(500);
    exit(json_encode(['error' => 'Data directory missing']));
}

function error(string $msg, int $code = 400): never {
    http_response_code($code);
    echo json_encode(['error' => $msg]);
    exit;
}

function validWord(string $w): bool {
    return is_numeric(preg_match('/^[a-z]{4}$/', $w));
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $_GET['action'] ?? '';

$word = $input['word'] ?? '';
if (!validWord($word)) {
    error('Invalid word');
}

$file = $DATA_DIR . '/' . $word . '.json';

if (!file_exists($file)) {
    file_put_contents($file, json_encode([
        'word' => $word,
        'todos' => []
    ], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
}

$data = json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);

switch ($action) {

    case 'list':
        echo json_encode($data['todos']);
        break;

    case 'add':
        $text = trim($input['text'] ?? '');
        if ($text === '') error('Empty todo');

        $data['todos'][] = [
            'id' => bin2hex(random_bytes(4)),
            'text' => $text,
            'done' => false
        ];
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
        echo json_encode(['ok' => true]);
        break;

    case 'toggle':
        foreach ($data['todos'] as &$t) {
            if ($t['id'] === $input['id']) {
                $t['done'] = !$t['done'];
                break;
            }
        }
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
        echo json_encode(['ok' => true]);
        break;

    case 'edit':
        foreach ($data['todos'] as &$t) {
            if ($t['id'] === $input['id']) {
                $t['text'] = trim($input['text']);
                break;
            }
        }
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
        echo json_encode(['ok' => true]);
        break;

    case 'delete':
        $data['todos'] = array_values(array_filter(
            $data['todos'],
            fn($t) => $t['id'] !== $input['id']
        ));
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
        echo json_encode(['ok' => true]);
        break;

    default:
        error('Unknown action');
}
