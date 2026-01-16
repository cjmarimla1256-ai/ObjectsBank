<?php
include "classes/Account.php";
include "classes/Customer.php";

$accounts = [
    new Account(20489446, "Checking", -20),
    new Account(20148896, "Savings", 380),
    new Account(30991234, "Payroll", 12500),
    new Account(40122345, "Emergency Fund", 5000)
];

$customer = new Customer("Chleo Jae", "Marimla", $accounts);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Bank Accounts</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

  <header>
    <img src="img/logo.svg.png" alt="Bank Logo">
  </header>

  <section>
    <h2>NAME: <?php echo $customer->getFullName(); ?></h2>

    <table>
      <thead>
        <tr>
          <th>Account Number</th>
          <th>Account Type</th>
          <th>Balance</th>
        </tr>
      </thead>
      <tbody>

      <?php foreach ($customer->accounts as $account): ?>
        <tr>
          <td><?php echo $account->accountNumber; ?></td>
          <td><?php echo $account->accountType; ?></td>

          <?php if ($account->balance >= 0): ?>
            <td class="important">₱ <?php echo number_format($account->balance, 2); ?></td>
          <?php else: ?>
            <td class="overdrawn">₱ <?php echo number_format($account->balance, 2); ?></td>
          <?php endif; ?>

        </tr>
      <?php endforeach; ?>

      </tbody>
    </table>
  </section>

</body>
</html>
