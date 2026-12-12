<?php

declare(strict_types=1);

namespace Yserf\Repositories;

use PDO;

final class CmsRepository
{
    public static function settingsMap(PDO $pdo): array
    {
        $rows = $pdo->query('SELECT setting_key, setting_value FROM org_settings')->fetchAll();
        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['setting_key']] = (string) ($r['setting_value'] ?? '');
        }
        return $map;
    }

    public static function publicSidebarTree(PDO $pdo): array
    {
        $rows = $pdo->query(
            'SELECT * FROM navigation_items
             WHERE menu_location = "public_sidebar" AND is_active = 1
             ORDER BY sort_order ASC, id ASC'
        )->fetchAll();

        $groups = [];
        $childrenByParent = [];
        foreach ($rows as $row) {
            if ($row['parent_id'] === null) {
                $groups[] = $row;
            } else {
                $childrenByParent[(int) $row['parent_id']][] = $row;
            }
        }

        foreach ($groups as &$g) {
            $g['items'] = $childrenByParent[(int) $g['id']] ?? [];
        }
        unset($g);

        return array_values(array_filter($groups, static fn (array $g): bool => !empty($g['items'])));
    }

    public static function allNavigationItems(PDO $pdo): array
    {
        return $pdo->query(
            'SELECT n.*, p.label_en AS parent_label
             FROM navigation_items n
             LEFT JOIN navigation_items p ON p.id = n.parent_id
             ORDER BY n.menu_location ASC, COALESCE(n.parent_id, n.id) ASC, n.parent_id IS NOT NULL ASC, n.sort_order ASC'
        )->fetchAll();
    }

    public static function pageSections(PDO $pdo, string $pageSlug = 'home', bool $publishedOnly = true): array
    {
        $sql = 'SELECT * FROM page_sections WHERE page_slug = ?';
        if ($publishedOnly) {
            $sql .= ' AND is_visible = 1 AND status = "published"';
        }
        $sql .= ' ORDER BY sort_order ASC, id ASC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$pageSlug]);
        $sections = $stmt->fetchAll();

        $itemStmt = $pdo->prepare(
            'SELECT * FROM page_section_items WHERE section_id = ? AND is_active = 1 ORDER BY sort_order ASC, id ASC'
        );
        foreach ($sections as &$sec) {
            $itemStmt->execute([(int) $sec['id']]);
            $sec['items'] = $itemStmt->fetchAll();
        }
        unset($sec);

        return $sections;
    }

    public static function pageBySlug(PDO $pdo, string $slug, bool $publishedOnly = true): ?array
    {
        $sql = 'SELECT * FROM cms_pages WHERE slug = ? AND deleted_at IS NULL';
        if ($publishedOnly) {
            $sql .= ' AND status = "published"';
        }
        $sql .= ' LIMIT 1';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function publicPosts(PDO $pdo, string $type, int $limit = 12): array
    {
        $stmt = $pdo->prepare(
            'SELECT * FROM cms_posts
             WHERE post_type = ? AND status = "published" AND deleted_at IS NULL
               AND (starts_at IS NULL OR starts_at <= CURDATE())
               AND (ends_at IS NULL OR ends_at >= CURDATE())
             ORDER BY priority ASC, published_at DESC, id DESC
             LIMIT ?'
        );
        $stmt->bindValue(1, $type, PDO::PARAM_STR);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function adminPosts(PDO $pdo, ?string $type = null, ?string $status = null, string $search = ''): array
    {
        $where = ['deleted_at IS NULL'];
        $params = [];
        if ($type !== null && $type !== '' && $type !== 'ALL') {
            $where[] = 'post_type = ?';
            $params[] = $type;
        }
        if ($status !== null && $status !== '' && $status !== 'ALL') {
            $where[] = 'status = ?';
            $params[] = $status;
        }
        if ($search !== '') {
            $where[] = '(title_en LIKE ? OR title_hi LIKE ? OR category LIKE ?)';
            $like = '%' . $search . '%';
            array_push($params, $like, $like, $like);
        }

        $sql = 'SELECT * FROM cms_posts WHERE ' . implode(' AND ', $where) . ' ORDER BY updated_at DESC, id DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function mediaList(PDO $pdo, ?string $category = null): array
    {
        if ($category !== null && $category !== '' && $category !== 'ALL') {
            $stmt = $pdo->prepare('SELECT * FROM media_library WHERE category = ? ORDER BY id DESC');
            $stmt->execute([$category]);
            return $stmt->fetchAll();
        }
        return $pdo->query('SELECT * FROM media_library ORDER BY id DESC')->fetchAll();
    }
}
