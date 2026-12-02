<?php
$r = current_route();
if (str_starts_with($r, 'finance/budget')) $r = 'finance/budget';
if (preg_match('#^finance/transactions/\d+#', $r)) $r = 'finance/transactions';
echo '<p class="crumb-back"><a href="' . e(url('finance')) . '">← Finance</a></p>';
echo seg_nav([
    'finance' => 'Overview',
    'finance/transactions' => 'All entries',
    'finance/budget' => 'Budget',
    'finance/cashbook' => 'Account entries',
    'finance/statement' => 'Money in & out by category',
], [], $r, 'Cash book');
