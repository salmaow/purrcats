<?php
    require_once '../config.php';
    requireAdmin();

    $cat_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if (!$cat_id) {
        header("Location: dashboard.php");
        exit();
    }

    $db = getDBConnection();
    $stmt = $db->prepare("SELECT * FROM cats WHERE id = ?");
    $stmt->execute([$cat_id]);
    $cat = $stmt->fetch();

    if (!$cat) {
        header("Location: dashboard.php");
        exit();
    }

    // Check if cat has adoptions
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM adoptions WHERE cat_id = ?");
    $stmt->execute([$cat_id]);
    $has_adoptions = $stmt->fetch()['total'] > 0;

    if ($has_adoptions) {
        $_SESSION['error'] = "Tidak bisa menghapus kucing yang sudah memiliki transaksi adopsi!";
        header("Location: dashboard.php");
        exit();
    }

    // Delete foto
    if ($cat['foto'] && file_exists('../' . $cat['foto'])) {
        unlink('../' . $cat['foto']);
    }

    // Delete from database
    $stmt = $db->prepare("DELETE FROM cats WHERE id = ?");
    if ($stmt->execute([$cat_id])) {
        $_SESSION['success'] = "Kucing " . htmlspecialchars($cat['nama']) . " berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus kucing.";
    }

    header("Location: dashboard.php");
    exit();
?>