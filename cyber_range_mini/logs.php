<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

require_auth();

$pdo = app_db();
$stmt = $pdo->query(
    'SELECT l.id, l.scenario, l.input_data, l.result_summary, l.ip_address, l.created_at, u.full_name
     FROM event_logs l
     LEFT JOIN users u ON u.id = l.user_id
     ORDER BY l.created_at DESC, l.id DESC
     LIMIT 120'
);
$logs = $stmt->fetchAll();

render_head('Journaux');
?>
<section class="mb-6">
    <h1 class="text-3xl font-black">Journaux d'evenements</h1>
    <p class="text-slate-400 mt-1">Historique des simulations executees.</p>
</section>

<section class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-950 text-slate-300">
                <tr>
                    <th class="text-left px-4 py-3">Date</th>
                    <th class="text-left px-4 py-3">Scenario</th>
                    <th class="text-left px-4 py-3">Utilisateur</th>
                    <th class="text-left px-4 py-3">Resultat</th>
                    <th class="text-left px-4 py-3">Payload</th>
                    <th class="text-left px-4 py-3">IP</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr class="border-t border-slate-800">
                        <td class="px-4 py-3 text-slate-400 whitespace-nowrap"><?= htmlspecialchars((string) $log['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="px-4 py-3 whitespace-nowrap"><span class="px-2 py-1 rounded bg-slate-800"><?= htmlspecialchars((string) $log['scenario'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        <td class="px-4 py-3 whitespace-nowrap"><?= htmlspecialchars((string) ($log['full_name'] ?? 'N/A'), ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="px-4 py-3"><?= htmlspecialchars((string) $log['result_summary'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="px-4 py-3 max-w-md"><div class="truncate"><?= htmlspecialchars((string) $log['input_data'], ENT_QUOTES, 'UTF-8') ?></div></td>
                        <td class="px-4 py-3 whitespace-nowrap text-slate-400"><?= htmlspecialchars((string) $log['ip_address'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (count($logs) === 0): ?>
                    <tr><td colspan="6" class="px-4 py-6 text-center text-slate-400">Aucun evenement journalise.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php render_footer();
