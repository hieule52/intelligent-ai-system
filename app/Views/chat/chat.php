<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat với <?= htmlspecialchars($friend['username']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/chat.css">
</head>

<body>
    <div class="container mt-5">
        <h3>Chat với <?= htmlspecialchars($friend['username']) ?></h3>

        <div class="chat-box border rounded p-3 mb-3" id="chatBox" style="height: 400px; overflow-y: auto;">
            <?php foreach ($messages as $m): ?>
                <div>
                    <strong><?= $m['sender_id'] == $_SESSION['user_id'] ? 'Bạn' : htmlspecialchars($friend['username']) ?>:</strong>
                    <?= htmlspecialchars($m['content']) ?>
                </div>
            <?php endforeach; ?>
        </div>

        <form action="/chat/send" method="POST">
            <input type="hidden" name="receiver_id" value="<?= $friend['id'] ?>">
            <input type="text" name="content" placeholder="Nhập tin nhắn..." required>
            <button type="submit">Gửi</button>
        </form>

    </div>

</body>

</html>