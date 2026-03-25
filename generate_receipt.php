<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fee Receipt - Fazal Public Model School</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', 'Segoe UI', 'Roboto', sans-serif;
            background: curl_multi_remove_handle;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            position: relative;
        }
        
        /* Print Button - Top Right Corner */
        .print-btn-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }
        
        .print-btn {
            background: linear-gradient(135deg, #0f2b3d, #1a4a6f);
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 40px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: inherit;
        }
        
        .print-btn:hover {
            transform: scale(1.02);
            background: linear-gradient(135deg, #1a4a6f, #0f2b3d);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }
        
        /* Receipt Container - Centered */
        .receipt-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }
        
        .receipt {
            max-width: 520px;
            width: 100%;
            background: white;
            border-radius: 28px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        
        /* Header Section with Logo */
        .receipt-header {
            background: linear-gradient(135deg, #0f2b3d 0%, #1a4a6f 100%);
            color: white;
            text-align: center;
            padding: 25px 20px;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
        }
        
        .school-logo {
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 100%;
            
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .school-logo img {
            width: 90%;
            height: 90%;
            object-fit: cover;
            align-items: center;
            justify-content: center;
        }
        
        /* Fallback if image doesn't load */
        .school-logo img[src=""],
        .school-logo img:not([src]) {
            display: none;
        }
        
        .logo-text {
            text-align: left;
        }
        
        .school-name {
            font-size: 1.4rem;
            font-weight: 800;
            letter-spacing: 1px;
            line-height: 1.3;
        }
        
        .school-name span {
            font-size: 0.9rem;
            font-weight: 400;
            display: block;
        }
        
        .school-address {
            font-size: 0.7rem;
            opacity: 0.9;
            margin-top: 5px;
        }
        
        .estd {
            font-size: 0.65rem;
            opacity: 0.8;
            margin-top: 3px;
        }
        
        /* Receipt Title */
        .receipt-title {
            background: #f8fafc;
            padding: 15px;
            text-align: center;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .receipt-title h2 {
            color: #0f2b3d;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }
        
        .receipt-no {
            color: #64748b;
            font-size: 0.75rem;
            font-family: monospace;
            background: #eef2ff;
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
        }
        
        /* Student Info Card */
        .student-info {
            background: #f8fafc;
            margin: 20px;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        
        .info-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        
        .info-label {
            font-weight: 600;
            color: #64748b;
            font-size: 0.7rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        
        .info-value {
            color: #0f2b3d;
            font-weight: 600;
            font-size: 1rem;
        }
        
        /* Fee Details */
        .fee-details {
            padding: 0 20px;
            margin-bottom: 20px;
        }
        
        .fee-card {
            background: #f8fafc;
            border-radius: 16px;
            padding: 20px;
        }
        
        .fee-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .fee-row:last-child {
            border-bottom: none;
        }
        
        .fee-label {
            font-weight: 500;
            color: #475569;
        }
        
        .fee-amount {
            font-weight: 600;
            color: #0f2b3d;
        }
        
        .paid-row {
            background: #f0fdf4;
            margin: 0 -20px;
            padding: 12px 20px;
            border-radius: 12px;
        }
        
        .pending-row {
            background: #fef9e6;
            margin: 0 -20px;
            padding: 12px 20px;
            border-radius: 12px;
            margin-top: 10px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #0f2b3d;
            font-weight: 800;
            font-size: 1.05rem;
        }
        
        .pending-alert {
            background: #fef2e0;
            margin: 15px 20px;
            padding: 15px 20px;
            border-radius: 12px;
            border-left: 4px solid #f59e0b;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .alert-text {
            color: #b45309;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .alert-amount {
            font-size: 1.3rem;
            font-weight: 800;
            color: #dc2626;
        }
        
        /* Payment Method */
        .payment-method {
            background: #eef2ff;
            margin: 0 20px 20px 20px;
            padding: 15px 20px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .method-item {
            display: flex;
            gap: 10px;
            align-items: baseline;
        }
        
        .method-label {
            font-weight: 600;
            color: #475569;
            font-size: 0.8rem;
        }
        
        .method-value {
            color: #0f2b3d;
            font-weight: 500;
        }
        
        /* Footer */
        .footer {
            background: #f8fafc;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
        }
        
        .signature {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed #cbd5e1;
        }
        
        .sign-line {
            text-align: center;
        }
        
        .sign-line div {
            width: 160px;
            border-bottom: 1px solid #94a3b8;
            margin-bottom: 5px;
        }
        
        .sign-line small {
            font-size: 0.7rem;
            color: #64748b;
        }
        
        .footer-note {
            margin-top: 15px;
            font-size: 0.6rem;
            color: #94a3b8;
        }
        
        /* Print Styles */
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            
            .print-btn-container {
                display: none;
            }
            
            .receipt {
                box-shadow: none;
                border-radius: 0;
                max-width: 100%;
            }
            
            .receipt-header {
                background: #0f2b3d;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
        
        /* Mobile Responsive */
        @media (max-width: 550px) {
            body {
                padding: 20px 15px;
            }
            
            .print-btn-container {
                position: static;
               
                text-align: center;
            }
            
            .print-btn {
                width: 180%;
                justify-content: center;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            
            .logo-container {
                flex-direction: column;
                text-align: center;
            }
            
            .logo-text {
                text-align: center;
            }
            
            .signature {
                flex-direction: column;
                gap: 20px;
                align-items: center;
            }
            
            .pending-alert {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</head>
<body>
    <!-- Print Button - Top Right Corner -->
    <div class="print-btn-container">
    <button class="print-btn" onclick="window.print()" style="background: linear-gradient(135deg, #2563eb, #1e40af);">
        🖨️ Print Receipt
    </button><br>
    <button class="print-btn" onclick="downloadReceipt()" style="background: linear-gradient(135deg, #10b981, #059669); ">
        📥 Download as PDF
    </button>
</div>
    
    <!-- Receipt Container - Centered -->
    <div class="receipt-wrapper">
        <div class="receipt" id="receipt">
            <!-- Header with School Logo -->
            <div class="receipt-header">
                <div class="logo-container">
                    <div class="school-logo">
                        <img src="mylogo.png" alt="School Logo" 
                             onerror="this.onerror=null; this.parentElement.innerHTML='📚'">
                    </div>
                    <div class="logo-text">
                        <div class="school-name">
                            FAZAL PUBLIC MODEL<br>
                            <span>SCHOOL</span>
                        </div>
                        <div class="school-address">Pajian, Rawind, Lahore</div>
                        <div class="estd">Since 2002</div>
                    </div>
                </div>
            </div>
            
            <!-- Receipt Title -->
            <div class="receipt-title">
                <h2>FEE RECEIPT</h2>
                <div class="receipt-no" id="receiptNo">RCP-20260325-542</div>
            </div>
            
            <!-- Student Information - Grid Layout -->
            <div class="student-info">
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Student Name</span>
                        <span class="info-value" id="studentName">Haroon</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Class</span>
                        <span class="info-value" id="studentClass">7th</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Roll Number</span>
                        <span class="info-value" id="rollNo">435</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Month/Year</span>
                        <span class="info-value" id="month">March 2026</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Payment Date</span>
                        <span class="info-value" id="paymentDate">25-03-2026</span>
                    </div>
                </div>
            </div>
            
            <!-- Fee Details -->
            <div class="fee-details">
                <div class="fee-card">
                    <div class="fee-row">
                        <span class="fee-label">Monthly Fee</span>
                        <span class="fee-amount" id="monthlyFee">Rs 2,800.00</span>
                    </div>
                    
                    <div class="paid-row">
                        <div class="fee-row" style="border-bottom: none; padding: 0;">
                            <span class="fee-label">✓ Total Paid</span>
                            <span class="fee-amount" style="color: #10b981;" id="totalPaid">Rs 2,200.00</span>
                        </div>
                    </div>
                    
                    <div class="pending-row">
                        <div class="fee-row" style="border-bottom: none; padding: 0;">
                            <span class="fee-label">⚠️ Pending Dues</span>
                            <span class="fee-amount" style="color: #dc2626;" id="pendingAmount">Rs 600.00</span>
                        </div>
                    </div>
                    
                    <div class="total-row">
                        <span>Total Monthly Fee</span>
                        <span id="grandTotal">Rs 2,800.00</span>
                    </div>
                </div>
            </div>
            
            <!-- Pending Alert -->
            <div class="pending-alert" id="pendingAlert">
                <div class="alert-text">
                    ⚠️ Remaining Dues
                </div>
                <div class="alert-amount" id="alertPendingAmount">Rs 600.00</div>
            </div>
            
            <!-- Payment Method -->
            <div class="payment-method">
                <div class="method-item">
                    <span class="method-label">Payment Method</span>
                    <span class="method-value" id="paymentMethod">Cash</span>
                </div>
                <div class="method-item">
                    <span class="method-label">Generated By</span>
                    <span class="method-value" id="generatedBy">admin</span>
                </div>
            </div>
            
            <!-- Footer with Signature -->
            <div class="footer">
                <div class="signature">
                    <div class="sign-line">
                        <div></div>
                        <small>Student's Signature</small>
                    </div>
                    <div class="sign-line">
                        <div></div>
                        <small>Authorized Signatory</small>
                    </div>
                </div>
                <div class="footer-note">
                    * This is a computer generated receipt
                </div>
            </div>
        </div>
    </div>

    <script>
        // 🔥 Receipt Data
        const receiptData = {
            receiptNo: "RCP-20260325-542",
            studentName: "Haroon",
            studentClass: "7th",
            rollNo: "435",
            month: "March 2026",
            paymentDate: "25-03-2026",
            monthlyFee: 2800,
            totalPaid: 2200,
            pendingAmount: 600,
            paymentMethod: "Cash",
            generatedBy: "admin"
        };
        
        function displayReceipt(data) {
            document.getElementById('receiptNo').textContent = data.receiptNo;
            document.getElementById('studentName').textContent = data.studentName;
            document.getElementById('studentClass').textContent = data.studentClass;
            document.getElementById('rollNo').textContent = data.rollNo;
            document.getElementById('month').textContent = data.month;
            document.getElementById('paymentDate').textContent = data.paymentDate;
            document.getElementById('monthlyFee').textContent = `Rs ${data.monthlyFee.toLocaleString()}.00`;
            document.getElementById('totalPaid').textContent = `Rs ${data.totalPaid.toLocaleString()}.00`;
            document.getElementById('pendingAmount').textContent = `Rs ${data.pendingAmount.toLocaleString()}.00`;
            document.getElementById('grandTotal').textContent = `Rs ${data.monthlyFee.toLocaleString()}.00`;
            document.getElementById('alertPendingAmount').textContent = `Rs ${data.pendingAmount.toLocaleString()}.00`;
            document.getElementById('paymentMethod').textContent = data.paymentMethod;
            document.getElementById('generatedBy').textContent = data.generatedBy;
            
            if (data.pendingAmount <= 0) {
                document.getElementById('pendingAlert').style.display = 'none';
            }
        }
        
        displayReceipt(receiptData);
        // Download receipt as PDF
function downloadReceipt() {
    const element = document.getElementById('receipt');
    const opt = {
        margin:        [0.5, 0.5, 0.5, 0.5],
        filename:     `Receipt_${document.getElementById('receiptNo').innerText}.pdf`,
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2, letterRendering: true },
        jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
    };
    html2pdf().set(opt).from(element).save();
}
    </script>
</body>
</html>