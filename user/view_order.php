<div class="orders-panel" id="my-orders">
        <h2>My Orders</h2>
        <p>Below are all the bookings you have placed so far.</p>

        <?php if ($orders_query && mysqli_num_rows($orders_query) > 0): ?>
            <div class="table-responsive">
                <table class="orders-table">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Mobile</th>
                        <th>Address</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $count = 1; while ($order = mysqli_fetch_assoc($orders_query)): ?>
                        <tr>
                            <td><?php echo $count++; ?></td>
                            <td><?php echo htmlspecialchars($order['pname'] ?: 'Product'); ?></td>
                            <td><?php echo htmlspecialchars($order['quantity']); ?></td>
                            <td>₹<?php echo htmlspecialchars($order['total_amount']); ?></td>
                            <td><?php echo htmlspecialchars($order['mobile']); ?></td>
                            <td><?php echo htmlspecialchars($order['address']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="no-orders">You have not placed any orders yet.</div>
        <?php endif; ?>
    </div>

    <div class="footer">© 2026 Online Grocery Store</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>