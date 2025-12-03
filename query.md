# Coding Challenge MySQL

This repository contains a set of MySQL exercises based on an e-commerce schema. The schema includes the following tables:

-   `customers`
-   `products`
-   `orders`
-   `order_items`
-   `reviews`

> **Note:** The seed data for these tables is provided in the `seed_data.sql` file. You can focus on writing queries and solving the challenges without worrying about the schema or data insertion.

## Exercise Questions

### Question 1: Total Sales Revenue by Product

**Task:**  
Write a SQL query that computes the total revenue for each product. Revenue is defined as the sum of (`quantity` × `price`) from all associated order items. Your result should include the product ID, product name, and total revenue, sorted in descending order of revenue.

**Solution:**

```sql
SELECT
    p.id AS product_id,
    p.name AS product_name,
    COALESCE(SUM(oi.quantity * oi.price), 0) AS total_revenue
FROM products p
LEFT JOIN order_items oi ON p.id = oi.product_id
GROUP BY p.id, p.name
ORDER BY total_revenue DESC;
```

---

### Question 2: Top Customers by Spending

**Task:**  
Write a SQL query to identify the top 5 customers based on total spending. Calculate each customer's total spending by summing up the value of all their orders (i.e., the sum of `quantity` × `price` for each order item). Return the customer ID, name, and total spending.

**Solution:**

```sql
SELECT
    c.id AS customer_id,
    c.name,
    SUM(oi.quantity * oi.price) AS total_spending
FROM customers c
JOIN orders o ON c.id = o.customer_id
JOIN order_items oi ON o.id = oi.order_id
GROUP BY c.id, c.name
ORDER BY total_spending DESC
LIMIT 5;
```

---

### Question 3: Average Order Value per Customer

**Task:**  
Write a SQL query that calculates the average order value for each customer who has placed at least one order. The average order value should be computed as the total amount for an order divided by the number of orders for that customer. Return the customer ID, name, and average order value, sorted by average order value in descending order.

**Solution:**

```sql
SELECT
    c.id AS customer_id,
    c.name,
    AVG(order_total) AS average_order_value
FROM customers c
JOIN (
    SELECT
        o.customer_id,
        o.id AS order_id,
        SUM(oi.quantity * oi.price) AS order_total
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    GROUP BY o.customer_id, o.id
) order_totals ON c.id = order_totals.customer_id
GROUP BY c.id, c.name
ORDER BY average_order_value DESC;
```

---

### Question 4: Recent Orders

**Task:**  
Write a SQL query to list all orders placed within the last 30 days. For each order, return the order ID, the customer's name, the order date, and the order status. Use an appropriate join between the `orders` and `customers` tables. You may assume the current date is given by `NOW()`.

**Solution:**

```sql
SELECT
    o.id AS order_id,
    c.name AS customer_name,
    o.order_date,
    o.status
FROM orders o
JOIN customers c ON o.customer_id = c.id
WHERE o.order_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
ORDER BY o.order_date DESC;
```

---

### Question 5: Running Total of Customer Spending

**Task:**  
Using a Common Table Expression (CTE), write a SQL query that returns, for each customer, a list of their orders ordered by `order_date` along with a running total of spending up to each order. Your output should include:

-   Customer ID
-   Order ID
-   Order Date
-   Order Total (the sum of `quantity` × `price` for that order)
-   Running Total of spending for that customer

**Solution:**

```sql
WITH order_totals AS (
    SELECT
        o.customer_id,
        o.id AS order_id,
        o.order_date,
        SUM(oi.quantity * oi.price) AS order_total
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    GROUP BY o.customer_id, o.id, o.order_date
)
SELECT
    customer_id,
    order_id,
    order_date,
    order_total,
    SUM(order_total) OVER (
        PARTITION BY customer_id
        ORDER BY order_date
        ROWS UNBOUNDED PRECEDING
    ) AS running_total
FROM order_totals
ORDER BY customer_id, order_date;
```

---

### Question 6: Product Review Summary

**Task:**  
Write a SQL query to generate a summary for each product that includes:

-   Product ID
-   Product Name
-   Average Review Rating
-   Total Number of Reviews

Ensure that products without any reviews are also listed (you may display a count of 0 or NULL for the average rating). Sort the results by average rating in descending order (and then by the number of reviews if needed).

**Solution:**

```sql
SELECT
    p.id AS product_id,
    p.name AS product_name,
    AVG(r.rating) AS average_rating,
    COUNT(r.id) AS total_reviews
FROM products p
LEFT JOIN reviews r ON p.id = r.product_id
GROUP BY p.id, p.name
ORDER BY average_rating DESC, total_reviews DESC;
```

---

### Question 7: Customers Without Orders

**Task:**  
Write a SQL query to find all customers who have never placed an order. The output should include the customer ID and customer name.

**Solution:**

```sql
SELECT
    c.id AS customer_id,
    c.name
FROM customers c
LEFT JOIN orders o ON c.id = o.customer_id
WHERE o.customer_id IS NULL;
```

---

### Question 8: Update Last Purchased Date

**Task:**  
Write a SQL statement (or a series of statements) to update the `last_purchased` column in the `products` table. For each product, set the value to the most recent order date from the orders that contain that product.  
_Hint:_ You'll need to join the `order_items` and `orders` tables to retrieve the order date.

**Solution:**

```sql
UPDATE products p
SET last_purchased = (
    SELECT MAX(o.order_date)
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    WHERE oi.product_id = p.id
)
WHERE p.id IN (
    SELECT DISTINCT product_id
    FROM order_items
);
```

---

### Question 9: Transaction Scenario

**Task:**  
Simulate placing an order by writing a MySQL transaction that does the following:

-   Deducts the ordered quantity from a product's stock.
-   Inserts a new record in the `orders` table.
-   Inserts one or more records in the `order_items` table for that order.
-   Updates the product's `last_purchased` timestamp with the order date.

Ensure that your transaction includes error handling so that if any part fails, the entire transaction is rolled back. Provide the complete SQL code for the transaction.

**Solution:**

```sql
START TRANSACTION;

DECLARE EXIT HANDLER FOR SQLEXCEPTION
BEGIN
    ROLLBACK;
    RESIGNAL;
END;

-- Check if product has sufficient stock
SET @product_id = 1;
SET @quantity = 2;
SET @customer_id = 1;
SET @price = 999.99;

SELECT stock INTO @current_stock
FROM products
WHERE id = @product_id;

IF @current_stock < @quantity THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Insufficient stock';
END IF;

-- Insert new order
INSERT INTO orders (customer_id, order_date, status)
VALUES (@customer_id, NOW(), 'pending');

SET @order_id = LAST_INSERT_ID();

-- Insert order item
INSERT INTO order_items (order_id, product_id, quantity, price)
VALUES (@order_id, @product_id, @quantity, @price);

-- Update product stock
UPDATE products
SET stock = stock - @quantity,
    last_purchased = NOW()
WHERE id = @product_id;

COMMIT;
```

---

### Question 10: Query Optimization and Indexing (Short Answer)

**Task:**  
Choose one of the queries you wrote above and answer the following:

-   Describe how you would use the `EXPLAIN` statement to analyze its performance.
-   Suggest any indexing or query refactoring improvements that could optimize its execution.

**Solution:**

**Query Analysis (Question 2 - Top Customers by Spending):**

```sql
EXPLAIN SELECT
    c.id AS customer_id,
    c.name,
    SUM(oi.quantity * oi.price) AS total_spending
FROM customers c
JOIN orders o ON c.id = o.customer_id
JOIN order_items oi ON o.id = oi.order_id
GROUP BY c.id, c.name
ORDER BY total_spending DESC
LIMIT 5;
```

**EXPLAIN Analysis:**

-   Look for table scan types (ALL, index, range, ref)
-   Check rows examined vs rows returned
-   Identify filesort operations
-   Monitor temporary table usage

**Optimization Suggestions:**

1. **Indexes to create:**

    ```sql
    CREATE INDEX idx_orders_customer_id ON orders(customer_id);
    CREATE INDEX idx_order_items_order_id ON order_items(order_id);
    CREATE INDEX idx_order_items_composite ON order_items(order_id, quantity, price);
    ```

2. **Query refactoring:** Use covering indexes to avoid lookups

---

### Question 11: Query Optimization Challenge

The following query is designed to calculate the total amount each customer has spent. It uses subqueries and the `IN` clause to aggregate order items, but it may not perform well on large datasets.

```sql
-- Unoptimized Query
SELECT
    c.id AS customer_id,
    c.name,
    (SELECT SUM(oi.quantity * oi.price)
     FROM order_items oi
     WHERE oi.order_id IN (
         SELECT o.id
         FROM orders o
         WHERE o.customer_id = c.id
     )
    ) AS total_spent
FROM customers c
WHERE c.id IN (SELECT DISTINCT customer_id FROM orders)
ORDER BY total_spent DESC;
```

**Optimized Solution:**

```sql
-- Optimized Query using JOINs
SELECT
    c.id AS customer_id,
    c.name,
    SUM(oi.quantity * oi.price) AS total_spent
FROM customers c
INNER JOIN orders o ON c.id = o.customer_id
INNER JOIN order_items oi ON o.id = oi.order_id
GROUP BY c.id, c.name
ORDER BY total_spent DESC;
```

**Performance Improvements:**

1. **Eliminated correlated subqueries** - replaced with efficient JOINs
2. **Removed IN clauses** - direct JOIN relationships
3. **Single table scan** - instead of multiple nested queries
4. **Better index utilization** - JOINs can leverage foreign key indexes

**Recommended Indexes:**

```sql
CREATE INDEX idx_orders_customer_id ON orders(customer_id);
CREATE INDEX idx_order_items_order_id ON order_items(order_id);
```
