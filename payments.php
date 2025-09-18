<?php 
    require __DIR__ . "/header.php"; 
    $HID = intval($_GET['hid']);
    if (isset($_GET['hid'])){
    $hall_details = getHallDetails($conn, $HID);
    }
    $VAT=0;
?>
<center>
<div align="center" class="payment-cont">
    <h3 class="book-invoice">Booking Invoice - <?php echo $hall_details["hall_name"]; ?> Hall</h3>
    <table>
        <thead>
            <tr>
                <th class="item-cell">Item</th>
                <th class="cost-cell">Cost (₦)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="item-cell">Cost of Hall</td>
                <td class="cost-cell"><?php echo number_format($hall_details["cost_of_hall"],2); ?></td>
            </tr>
            <tr>
                <td class="item-cell">Obligatory Charge</td>
                <td class="cost-cell"><?php echo number_format($hall_details["obligatory_fee"],2); ?></td>
            </tr>
            <tr>
                <td class="item-cell">Caution fee</td>
                <td class="cost-cell"><?php echo number_format($hall_details["caution_fee"],2); ?></td>
            </tr>
            <tr>
                <td class="item-cell">VAT (7%)</td>
                <td class="cost-cell"><?php 
                    $VAT = ($hall_details["cost_of_hall"] + $hall_details["obligatory_fee"])*0.07; 
                    echo number_format($VAT,2); ?>
                </td>
            </tr>
            <tr>
                <td class="item-cell"><b>Total</b></td>
                <td class="cost-cell"><b><?php 
                    $total = $hall_details["cost_of_hall"] + $hall_details["obligatory_fee"] +  $hall_details["caution_fee"] + $VAT; 
                    echo number_format($total,2); ?></b>
                </td>
            </tr>
        </tbody>
    </table>
</div>
<div><button class="pay-button">Pay with Remita</button> <button class="pay-button">Pay with Transfer</button> <button class="pay-button">Others</button></div>
<div class="upload-receipt-cont"><label>Upload Receipt</label><input type="file" accept="image/*, .pdf" class="upload-receipt"></div>
</center>

<?php require __DIR__ . "/footer.php"; ?>