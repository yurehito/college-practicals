<!-- Design a webpage that displays a list of notices retrieved from a MySQL database. Implement functionality to add new notices to the database using a form. Allow users to view and delete individual notices. Apply appropriate styling to the notices and ensure proper validation and sanitization of user input.  -->
<?php
session_start();

// Database connection: same database user used in Questions 23 and 24.
$host = 'localhost';
$username = 'phpuser';
$password = 'php123';
$database = 'mydatabase';

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die('Database connection failed. Please check that MariaDB is running and the database details are correct.');
}

$conn->set_charset('utf8mb4');

// Create a CSRF token for the add and delete forms.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];

// Escape values before displaying them in HTML.
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Process form submissions.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = (string)($_POST['csrf_token'] ?? '');

    if (!hash_equals($_SESSION['csrf_token'], $submittedToken)) {
        $errors[] = 'The form session expired or was invalid. Please try again.';
    } else {
        $action = (string)($_POST['action'] ?? '');

        if ($action === 'add') {
            $title = trim((string)($_POST['title'] ?? ''));
            $content = trim((string)($_POST['content'] ?? ''));

            if ($title === '') {
                $errors[] = 'Please enter a notice title.';
            } elseif (preg_match('/^.{1,150}$/us', $title) !== 1) {
                $errors[] = 'The title must be 150 characters or fewer.';
            }

            if ($content === '') {
                $errors[] = 'Please enter the notice content.';
            } elseif (preg_match('/^.{1,10000}$/us', $content) !== 1) {
                $errors[] = 'The notice content must be 10,000 characters or fewer.';
            }

            if (!$errors) {
                $stmt = $conn->prepare('INSERT INTO notices (title, content) VALUES (?, ?)');
                $stmt->bind_param('ss', $title, $content);

                if ($stmt->execute()) {
                    $stmt->close();
                    header('Location: q25.php?status=added');
                    exit;
                }

                $errors[] = 'Could not add the notice. Please try again.';
                $stmt->close();
            }
        } elseif ($action === 'delete') {
            $noticeId = filter_var(
                $_POST['notice_id'] ?? null,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            if ($noticeId === false || $noticeId === null) {
                $errors[] = 'Invalid notice selected.';
            } else {
                $stmt = $conn->prepare('DELETE FROM notices WHERE id = ?');
                $stmt->bind_param('i', $noticeId);

                if ($stmt->execute()) {
                    $stmt->close();
                    header('Location: q25.php?status=deleted');
                    exit;
                }

                $errors[] = 'Could not delete the notice. Please try again.';
                $stmt->close();
            }
        } else {
            $errors[] = 'Invalid form action.';
        }
    }
}

// Load one notice when the user selects View.
$selectedNotice = null;
$viewId = filter_var(
    $_GET['view'] ?? null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($viewId !== false && $viewId !== null) {
    $stmt = $conn->prepare('SELECT id, title, content, created_at FROM notices WHERE id = ?');
    $stmt->bind_param('i', $viewId);
    $stmt->execute();
    $result = $stmt->get_result();
    $selectedNotice = $result->fetch_assoc() ?: null;
    $stmt->close();
}

// Retrieve all notices for the notice list.
$notices = $conn->query(
    'SELECT id, title, content, created_at FROM notices ORDER BY created_at DESC, id DESC'
);

$status = (string)($_GET['status'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notice Board</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 16px;
            font-family: Arial, Helvetica, sans-serif;
            background: #f2f5f9;
            color: #253247;
        }

        .container {
            width: 100%;
            max-width: 850px;
            margin: 0 auto;
        }

        h1, h2 {
            color: #183153;
        }

        h1 {
            margin-bottom: 8px;
            text-align: center;
        }

        .subtitle {
            margin: 0 0 28px;
            color: #64748b;
            text-align: center;
        }

        .panel, .notice {
            margin-bottom: 20px;
            padding: 22px;
            background: #fff;
            border: 1px solid #e1e7ef;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(20, 40, 70, 0.05);
        }

        label {
            display: block;
            margin: 14px 0 7px;
            font-weight: bold;
        }

        input[type="text"], textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font: inherit;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        button, .view-link, .back-link {
            display: inline-block;
            padding: 9px 14px;
            border: 0;
            border-radius: 6px;
            color: #fff;
            background: #245da8;
            font: inherit;
            text-decoration: none;
            cursor: pointer;
        }

        button:hover, .view-link:hover, .back-link:hover {
            background: #19477f;
        }

        .submit-button {
            margin-top: 16px;
        }

        .delete-button {
            margin-left: 8px;
            background: #bd3434;
        }

        .delete-button:hover {
            background: #922626;
        }

        .notice h3 {
            margin: 0 0 8px;
            color: #183153;
        }

        .notice-date {
            margin-bottom: 12px;
            color: #718096;
            font-size: 0.9rem;
        }

        .notice-content {
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .message {
            margin-bottom: 16px;
            padding: 12px 14px;
            border-radius: 6px;
        }

        .success {
            color: #14532d;
            background: #dcfce7;
        }

        .error {
            color: #991b1b;
            background: #fee2e2;
        }

        .empty-message {
            color: #64748b;
            text-align: center;
        }

        .notice-actions {
            margin-top: 14px;
        }

        @media (max-width: 520px) {
            body {
                padding: 18px 10px;
            }

            .panel, .notice {
                padding: 16px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Notice Board</h1>
    <p class="subtitle">Add, view and delete notices.</p>

    <?php if ($status === 'added'): ?>
        <div class="message success">Notice added successfully.</div>
    <?php elseif ($status === 'deleted'): ?>
        <div class="message success">Notice deleted successfully.</div>
    <?php endif; ?>

    <?php if ($errors): ?>
        <div class="message error">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <section class="panel">
        <h2>Add a New Notice</h2>
        <form method="POST" action="q25.php">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
            <input type="hidden" name="action" value="add">

            <label for="title">Notice Title</label>
            <input type="text" id="title" name="title" maxlength="150" required>

            <label for="content">Notice Content</label>
            <textarea id="content" name="content" maxlength="10000" required></textarea>

            <button class="submit-button" type="submit">Add Notice</button>
        </form>
    </section>

    <?php if ($viewId !== false && $viewId !== null): ?>
        <section class="panel">
            <h2>Notice Details</h2>
            <?php if ($selectedNotice): ?>
                <article class="notice">
                    <h3><?= e($selectedNotice['title']) ?></h3>
                    <div class="notice-date">Posted: <?= e($selectedNotice['created_at']) ?></div>
                    <div class="notice-content"><?= nl2br(e($selectedNotice['content'])) ?></div>
                </article>
            <?php else: ?>
                <p class="empty-message">The selected notice was not found.</p>
            <?php endif; ?>
            <a class="back-link" href="q25.php">Back to all notices</a>
        </section>
    <?php endif; ?>

    <section>
        <h2>All Notices</h2>
        <?php if ($notices->num_rows > 0): ?>
            <?php while ($notice = $notices->fetch_assoc()): ?>
                <article class="notice">
                    <h3><?= e($notice['title']) ?></h3>
                    <div class="notice-date">Posted: <?= e($notice['created_at']) ?></div>
                    <div class="notice-content"><?= nl2br(e($notice['content'])) ?></div>

                    <div class="notice-actions">
                        <a class="view-link" href="q25.php?view=<?= (int)$notice['id'] ?>">View</a>

                        <form method="POST" action="q25.php" style="display: inline;"
                              onsubmit="return confirm('Are you sure you want to delete this notice?');">
                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="notice_id" value="<?= (int)$notice['id'] ?>">
                            <button class="delete-button" type="submit">Delete</button>
                        </form>
                    </div>
                </article>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="panel empty-message">No notices have been added yet.</div>
        <?php endif; ?>
    </section>
</div>
</body>
</html>
<?php
$conn->close();
?>