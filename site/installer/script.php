<?php
/**
 * Prepare fictional JS Support Ticket requests for the local Playground administrator.
 * SPDX-License-Identifier: GPL-3.0-or-later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;

final class Files_DeskLabInstallerScript
{
    public function install(): bool
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        if (!Factory::getApplication()->isClient('cli')
            || (int) $db->setQuery('SELECT COUNT(*) FROM #__users')->loadResult() !== 1
            || (int) $db->setQuery('SELECT COUNT(*) FROM #__js_ticket_tickets')->loadResult() !== 0) {
            throw new RuntimeException('Desk Lab requires a fresh single-user build with an empty ticket list.');
        }

        $uid = (int) $db->setQuery('SELECT id FROM #__users')->loadResult();
        $department = $db->setQuery('SELECT departmentname FROM #__js_ticket_departments WHERE id = 1')->loadResult();
        $priorities = $db->setQuery('SELECT priority FROM #__js_ticket_priorities WHERE id IN (1, 2, 3) ORDER BY id')->loadColumn();
        if (!$uid || $department !== 'Support' || $priorities !== ['Normal', 'Low', 'High']) {
            throw new RuntimeException('Check the Desk Lab user, department and priority mappings.');
        }

        // Insert data directly so the sample requests never trigger email notifications.
        $requests = [
            ['DSK1001', 2, 120, 'Update my certificate name',
             'My workshop certificate uses my initials. Could you reissue it with my full name, Casey Morgan?'],
            ['DSK1002', 1, 45, 'Missing workshop recording',
             'The photography workshop is listed under My Courses, but the recording link is missing. Where can I find the replay?'],
            ['DSK1003', 3, 10, 'Cannot join the live class',
             'The Join button sends me back to the course list. My live editing class starts in ten minutes. Can you check my enrollment?'],
        ];
        $db->transactionStart();
        try {
            foreach ($requests as [$tracking, $priority, $minutesAgo, $subject, $message]) {
                $created = gmdate('Y-m-d H:i:s', time() - 60 * $minutesAgo);
                $ticket = (object) [
                    'uid' => $uid, 'ticketid' => $tracking, 'departmentid' => 1, 'priorityid' => $priority,
                    'name' => 'Casey Morgan', 'email' => 'casey@example.invalid',
                    'subject' => $subject, 'message' => '<p>' . $message . '</p>',
                    'status' => 0, 'isoverdue' => 0, 'isanswered' => 0,
                    'created' => $created, 'update' => $created, 'params' => '{}',
                    // Leave hash null. JS Support Ticket creates it on first edit with the restored site's key.
                    'attachmentdir' => bin2hex(random_bytes(12)),
                ];
                $db->insertObject('#__js_ticket_tickets', $ticket, 'id');
            }

            // JS Support Ticket supplies its own navigation and sign-out link.
            // Keep Joomla’s original routes in the footer and the login form for guests.
            $db->setQuery("UPDATE #__modules SET `position` = 'footer'
                WHERE client_id = 0 AND module = 'mod_menu' AND `position` = 'sidebar-right'")->execute();
            $db->setQuery("UPDATE #__modules SET `position` = 'bottom-a',
                access = (SELECT id FROM #__viewlevels WHERE title = 'Guest' LIMIT 1)
                WHERE client_id = 0 AND module = 'mod_login' AND `position` = 'sidebar-right'")->execute();
            $db->setQuery("UPDATE #__modules SET published = 0
                WHERE client_id = 0 AND module = 'mod_breadcrumbs' AND `position` = 'breadcrumbs'")->execute();
            $db->transactionCommit();
        } catch (Throwable $error) {
            $db->transactionRollback();
            throw $error;
        }

        return true;
    }
}
