<?php
require __DIR__ . '/guard.php';
require_once __DIR__ . '/../story/cover.php';
check_post();
require_once __DIR__ . "/../profile-photo.php";

$action = field('action');
$id = filter_var(field('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
$page = in_array($action, ['delete', 'unpublish'], true) ? 'blogs' : 'categories';

if (in_array($action, ['suspend', 'activate', 'delete_user'], true)) {
    $page = 'users';
}

function admin_notice($message, $error = false) {
    global $page;
    $_SESSION['admin_notice'] = [$message, $error];
    redirect_to('../../admin-dashboard.php?page=' . $page);
}

if (!$id && $action !== 'add') admin_notice('Invalid selection.', true);

if ($action === 'suspend' || $action === 'activate') {
    $status = $action === 'suspend' ? 'suspended' : 'active';
    $conn->execute_query("UPDATE user SET account_status = ?, auth_version = auth_version + 1
        WHERE user_id = ? AND role = 'user' AND account_status <> ?", [$status, $id, $status]);
    if (!$conn->affected_rows) admin_notice('No change. Check the account status. Administrator accounts are protected.', true);
    admin_notice($status === 'active' ? 'Account activated.' : 'Account suspended. Existing sessions revoked.');
}

if ($action === 'delete_user') {
    if (field('confirm_delete') !== 'yes') admin_notice('Confirm deletion of the account and its blogs.', true);
    $conn->begin_transaction();
    try {
        $account = $conn->execute_query("SELECT profile_image FROM user
            WHERE user_id = ? AND role = 'user' FOR UPDATE", [$id])->fetch_assoc();
        if (!$account) {
            $conn->rollback();
            admin_notice('Account unavailable. Administrator accounts are protected.', true);
        }
        $covers = $conn->execute_query('SELECT cover_image FROM story WHERE user_id = ? FOR UPDATE', [$id]);
        $conn->execute_query('DELETE FROM story WHERE user_id = ?', [$id]);
        $conn->execute_query('DELETE FROM user WHERE user_id = ?', [$id]);
        $conn->commit();
    } catch (mysqli_sql_exception $error) {
        $conn->rollback();
        error_log('Account deletion failed: ' . $error->getCode());
        admin_notice('Could not delete the account. No records were removed.', true);
    }

    // Files cannot be rolled back. Remove only generated, unreferenced uploads after commit.
    delete_photo($account['profile_image'], $id);
    while ($cover = $covers->fetch_assoc()) {
        remove_unused_cover($conn, $cover['cover_image']);
    }
    admin_notice('Account and associated blogs deleted.');
}

if ($action === 'unpublish') {
    $conn->execute_query("UPDATE story SET status = 'draft' WHERE story_id = ? AND status = 'published'", [$id]);
    if (!$conn->affected_rows) admin_notice('This blog is no longer published.', true);
    admin_notice('Blog returned to drafts.');
}

if ($action === 'delete') {
    $conn->begin_transaction();
    $blog = $conn->execute_query('SELECT cover_image FROM story WHERE story_id = ? FOR UPDATE', [$id])->fetch_assoc();
    if (!$blog) {
        $conn->rollback();
        admin_notice('Blog no longer exists.', true);
    }
    $conn->execute_query('DELETE FROM story WHERE story_id = ?', [$id]);
    $conn->commit();
    remove_unused_cover($conn, $blog['cover_image']);
    admin_notice('Blog deleted.');
}

try {
    if ($action === 'remove') {
        // The foreign key protects both drafts and published blogs.
        $conn->execute_query('DELETE FROM category WHERE category_id = ?', [$id]);
        if (!$conn->affected_rows) admin_notice('Category no longer exists.', true);
        admin_notice('Category deleted.');
    }

    $name = preg_replace('/\s+/u', ' ', field('name'));
    $name = trim($name ?? '');
    if (!preg_match('/[^\p{C}\p{Z}]/u', $name) || mb_strlen($name) > 100) {
        admin_notice('Enter a category name of 1 to 100 characters.', true);
    }
    if ($action === 'add') {
        $conn->execute_query('INSERT INTO category (category_name) VALUES (?)', [$name]);
        admin_notice('Category added.');
    }
    if ($action === 'rename') {
        $conn->execute_query('UPDATE category SET category_name = ? WHERE category_id = ?', [$name, $id]);
        if (!$conn->affected_rows) {
            if (!$conn->execute_query('SELECT 1 FROM category WHERE category_id = ?', [$id])->num_rows) {
                admin_notice('Category no longer exists.', true);
            }
            admin_notice('Category name unchanged.');
        }
        admin_notice('Category renamed.');
    }
    admin_notice('Unknown action.', true);
} catch (mysqli_sql_exception $error) {
    switch ($error->getCode()) {
        case 1062: admin_notice('That category already exists.', true);
        case 1451: admin_notice('Categories with blogs cannot be deleted.', true);
        case 1366: admin_notice('The database cannot store these characters.', true);
        default: throw $error;
    }
}
