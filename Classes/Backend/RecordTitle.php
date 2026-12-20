<?php

declare(strict_types=1);

namespace Sgmoesv\Sailingprojects\Backend;

use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Record-Titel (label_userFunc) für Member- und Membership-Datensätze.
 *
 * Wird in allen Backend-Ansichten verwendet (List-/Records-Modul, Select-Felder,
 * FormEngine), damit dort Vorname und Spitzename mit ausgegeben werden.
 */
final class RecordTitle
{
    /**
     * Titel eines Person-Datensatzes: "Nachname, Vorname"
     */
    public static function member(array &$parameters): void
    {
        $row = $parameters['row'] ?? [];
        if (!is_array($row)) {
            return;
        }
        $lastName = trim((string)($row['last_name'] ?? ''));
        $firstName = trim((string)($row['first_name'] ?? ''));
        $title = trim($lastName . ', ' . $firstName, ', ');
        if ($title === '') {
            $title = 'Member #' . (int)($row['uid'] ?? 0);
        }
        $parameters['title'] = $title;
    }

    /**
     * Titel einer Mitgliedschaft: "Nachname, Vorname (Spitzename) – Projekttitel"
     */
    public static function membership(array &$parameters): void
    {
        $row = $parameters['row'] ?? [];
        if (!is_array($row)) {
            return;
        }

        $parts = [];

        $memberUid = self::scalarValue($row['member'] ?? 0);
        if ($memberUid > 0) {
            $memberRow = self::fetchRow('tx_sailingprojects_domain_model_member', $memberUid, 'first_name, last_name');
            if ($memberRow !== null) {
                $memberTitle = trim(trim((string)($memberRow['last_name'] ?? '')) . ', ' . trim((string)($memberRow['first_name'] ?? '')), ', ');
                if ($memberTitle !== '') {
                    $nickname = trim((string)($row['nickname'] ?? ''));
                    $parts[] = $nickname !== '' ? $memberTitle . ' (' . $nickname . ')' : $memberTitle;
                }
            }
        }

        if ($parts === []) {
            $nickname = trim((string)($row['nickname'] ?? ''));
            if ($nickname !== '') {
                $parts[] = $nickname;
            }
        }

        $projectUid = self::scalarValue($row['project'] ?? 0);
        if ($projectUid > 0) {
            $projectRow = self::fetchRow('tx_sailingprojects_domain_model_project', $projectUid, 'title');
            if ($projectRow !== null && trim((string)($projectRow['title'] ?? '')) !== '') {
                $parts[] = (string)$projectRow['title'];
            }
        }

        $title = implode(' – ', $parts);
        if ($title === '') {
            $title = 'Membership #' . (int)($row['uid'] ?? 0);
        }
        $parameters['title'] = $title;
    }

    /**
     * Select-Felder können im verarbeiteten Datensatz als Array vorliegen –
     * für die UID genügt jeweils der erste Wert.
     */
    private static function scalarValue(mixed $value): int
    {
        if (is_array($value)) {
            $value = $value[0] ?? 0;
        }
        return (int)$value;
    }

    /**
     * @return array<string, mixed>|null
     */
    private static function fetchRow(string $table, int $uid, string $fields): ?array
    {
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable($table);
        $row = $queryBuilder
            ->select(...GeneralUtility::trimExplode(',', $fields, true))
            ->from($table)
            ->where(
                $queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($uid)),
                $queryBuilder->expr()->eq('deleted', 0)
            )
            ->executeQuery()
            ->fetchAssociative();
        return is_array($row) ? $row : null;
    }
}
