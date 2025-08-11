<?php
include 'admin/db_connect.php';
$user_id = $_SESSION['user_id'];
$cart_total = $conn->query("SELECT SUM(qty * price) AS total FROM cart WHERE user_id = $user_id")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - Urbanji</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <link rel="stylesheet" href="path_to_your_css/bootstrap.min.css">
    <style>
        .img-field {
            width: calc(25%);
            max-height: 25vh;
            overflow: hidden;
            display: flex;
            justify-content: center;
        }
        .detail-field {
            width: calc(50%);
        }
        .amount-field {
            width: calc(25%);
            text-align:right;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .img-field img {
            max-width: 100%;
            max-height: 100%;
        }
        .qty-input {
            width: 75px;
            text-align: center;
        }

        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        @media (max-width: 768px) {
    .cart-item-flex {
        flex-direction: column !important;
        align-items: center;
        text-align: center;
    }

    .img-field, .detail-field, .amount-field {
        width: 100% !important;
        margin-bottom: 10px;
    }

    .img-field {
        max-height: 30vh;
    }
}

        
    </style>
</head>
<body>

<div class="container mt-4">
    <h3>Your Cart</h3>
    <?php
    $qry = $conn->query("SELECT c.*, p.item_code, p.name AS pname FROM cart c 
                        INNER JOIN products p ON p.id = c.product_id 
                        WHERE c.user_id = {$_SESSION['user_id']}");
    $total = 0;
    ?>
    <div class="row">
        <div class="col-md-8">
            <?php if ($qry->num_rows > 0): ?>
                <ul class="list-group">
                    <?php 
                    while ($row = $qry->fetch_array()):
                        $total += $row['qty'] * $row['price'];
                        $size = $conn->query("SELECT * FROM sizes WHERE id = {$row['size_id']}");
                        $size = $size->num_rows > 0 ? $size->fetch_array()['size'] : 'N/A';
                        $colour = $conn->query("SELECT * FROM colours WHERE id = {$row['colour_id']}");
                        $colour = $colour->num_rows > 0 ? $colour->fetch_array()['color'] : 'N/A';
                        $img = array();
                        if (isset($row['item_code']) && !empty($row['item_code'])):
                            if (is_dir('assets/uploads/products/' . $row['item_code'])):
                                $_fs = scandir('assets/uploads/products/' . $row['item_code']);
                                foreach ($_fs as $k => $v):
                                    if (is_file('assets/uploads/products/' . $row['item_code'] . '/' . $v) && !in_array($v, array('.', '..'))):
                                        $img[] = 'assets/uploads/products/' . $row['item_code'] . '/' . $v;
                                    endif;
                                endforeach;
                            endif;
                        endif;
                    ?>
                    <li class="list-group-item" data-id="<?php echo $row['id'] ?>" data-price="<?php echo $row['price'] ?>">
                        <div class="d-flex w-100 cart-item-flex">
                            <div class="img-field mr-4 img-thumbnail rounded">
                                <img src="<?php echo isset($img[0]) ? $img[0] : '' ?>" alt="" class="img-fluid rounded">
                            </div>
                            <div class="detail-field">
                                <p>Product Name: <b><?php echo $row['pname'] ?></b></p>
                                <p>Price: <b><?php echo number_format($row['price'], 2) ?></b></p>
                                <p>Parts: <b><?php echo $size ?></b></p>
                                <p>Services: <b><?php echo $colour ?></b></p>
                                <div class="d-flex col-sm-5">
                                    <span class="btn btn-sm btn-info btn-flat btn-minus"><b><i class="fa fa-minus"></i></b></span>
                                    <input type="" name="qty" class="form-control form-control-sm qty-input" value="<?php echo $row['qty'] ?>">
                                    <span class="btn btn-sm btn-info btn-flat btn-plus"><b><i class="fa fa-plus"></i></b></span>
                                </div>
                            </div>
                            <div class="amount-field">
                                <b class="amount"><?php echo number_format($row['qty'] * $row['price'], 2) ?></b>
                            </div>
                            <span class="float-right">
                                <button class="btn btn-sm btn-outline-danger rem_item" type="button" data-id="<?php echo $row['id'] ?>">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </span>
                        </div>
                    </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <center><b>No Item</b></center>
            <?php endif; ?>
        </div>
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white"><b>Total Amount</b></div>
                <div class="card-body">
                    <h4 class="text-right"><b id="tamount"><?php echo number_format($total, 2) ?></b></h4>
                </div>
            </div>
            <button class="btn btn-block btn-primary" id="checkout" type="button">Pay Now</button>
            <button class="btn btn-block btn-primary" id="checkout2" type="button">Checkout</button>

        </div>
    </div>
</div>

<script>
    $('.btn-minus').click(function() {
        var qty = $(this).siblings('input').val();
        qty = qty > 1 ? parseInt(qty) - 1 : 1;
        var input = $(this).siblings('input');
        var id = $(this).closest('li').attr('data-id');
        $.ajax({
            url: 'admin/ajax.php?action=update_cart',
            method: 'POST',
            data: { id: id, qty: qty },
            success: function(resp) {
                if (resp == 1) {
                    input.val(qty).trigger('change');
                    calc();
                }
            }
        });
    });

    $('.btn-plus').click(function() {
        var qty = $(this).siblings('input').val();
        qty = parseInt(qty) + 1;
        var input = $(this).siblings('input');
        var id = $(this).closest('li').attr('data-id');
        $.ajax({
            url: 'admin/ajax.php?action=update_cart',
            method: 'POST',
            data: { id: id, qty: qty },
            success: function(resp) {
                if (resp == 1) {
                    input.val(qty).trigger('change');
                    calc();
                }
            }
        });
    });

    function calc() {
        $('.qty-input').each(function() {
            var li = $(this).closest('li');
            var price = li.attr('data-price');
            var qty = $(this).val();
            var amount = parseFloat(qty) * parseFloat(price);
            li.find('.amount').text(amount.toLocaleString('en-US', {
                style: "decimal",
                maximumFractionDigits: 2,
                minimumFractionDigits: 2
            }));
        });

        var total = 0;
        $('.amount').each(function() {
            var amount = $(this).text().replace(/,/g, '');
            total += parseFloat(amount);
        });

        $('#tamount').text(total.toLocaleString('en-US', {
            style: "decimal",
            maximumFractionDigits: 2,
            minimumFractionDigits: 2
        }));
    }

    $('.rem_item').click(function() {
        var id = $(this).attr('data-id');
        if (confirm("Are you sure you want to remove this item from the cart?")) {
            $.ajax({
                url: 'admin/ajax.php?action=delete_cart',
                method: 'POST',
                data: { id: id },
                success: function(resp) {
                    if (resp == 1) {
                        alert("Item removed from cart");
                        setTimeout(function() {
                            location.reload();
                        }, 750);
                    }
                }
            });
        }
    });

    $('#checkout').click(function() {
        var totalAmount = <?= $cart_total ?>; // Use PHP variable for total amount
        var options = {
            "key": "rzp_test_CnfLyuka1Uxuoo", // Replace with your Razorpay Key ID
            "amount": totalAmount * 100, // Convert to paise
            "currency": "INR",
            "name": "Urbanji",
            "description": "Payment for Order",
            "handler": function(response) {
                // Send payment details to server
                fetch('payment_success.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        payment_id: response.razorpay_payment_id,
                        amount: totalAmount 
                    })
                })
                .then(res => res.text())
                .then(data => {
                    if (data === "1") {
                        alert("Payment successful! Order placed.");
                        window.location.href = "index.php?page=my_order";
                    } else {
                        alert("Payment failed or something went wrong.");
                    }
                });
            },
            "prefill": {
                "name": "<?= $_SESSION['user_name'] ?? 'Customer' ?>",
                "email": "<?= $_SESSION['user_email'] ?? '' ?>",
                "contact": "8252338182"
            },
            "theme": {
                "color": "#F37254"
            }
        };
        var rzp = new Razorpay(options);
        rzp.open();
    });
    $('#checkout2').click(function(){
     	uni_modal('Chechkout',"manage_order.php");
     })
</script>

</body>
</html>
