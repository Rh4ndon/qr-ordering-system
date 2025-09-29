// Main payment function that fetches GCash accounts
function payWithGcash(amount = 0) {
    // Show loading state
    showAlert('Loading GCash payment options...', 'info');
    
    // Fetch available GCash accounts from backend
    fetch('/api/gcash-accounts', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Failed to fetch GCash accounts');
        }
        return response.json();
    })
    .then(data => {
        if (!data.accounts || data.accounts.length === 0) {
            throw new Error('No GCash accounts available');
        }
        
        // Find the first available account (not at limit)
        const availableAccount = findAvailableAccount(data.accounts, amount);
        
        if (!availableAccount) {
            showAlert('All GCash accounts are at limit. Please try again later or use another payment method.', 'error');
            return;
        }
        
        // Show QR code and open GCash app
        displayGCashPayment(availableAccount, amount);
        
    })
    .catch(error => {
        console.error('GCash payment error:', error);
        showAlert('Failed to load GCash payment. Please try again.', 'error');
    });
}

// Find available GCash account based on limits
function findAvailableAccount(accounts, amount) {
    // First, try to find account with sufficient remaining limit
    for (const account of accounts) {
        if (account.status === 'active' && 
            account.dailyRemaining >= amount && 
            account.monthlyRemaining >= amount) {
            return account;
        }
    }
    
    // If no account has sufficient limit but amount is small, use the one with most remaining
    if (amount <= 1000) { // For small amounts, try any account with some limit
        const sortedAccounts = accounts
            .filter(acc => acc.status === 'active' && acc.dailyRemaining > 0)
            .sort((a, b) => b.dailyRemaining - a.dailyRemaining);
        
        return sortedAccounts[0] || null;
    }
    
    return null;
}

// Display GCash payment modal with account selection
function displayGCashPayment(account, amount) {
    const modal = document.createElement('div');
    modal.innerHTML = `
        <div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000; display: flex; justify-content: center; align-items: center;" onclick="closeGCashModal(this)">
            <div style="background: white; padding: 30px; border-radius: 15px; text-align: center; max-width: 350px; max-height: 90vh; overflow-y: auto;" onclick="event.stopPropagation()">
                <h3 style="margin: 0 0 15px 0; color: #1a73e8;">GCash Payment</h3>
                
                <!-- Account Info -->
                <div style="background: #f8f9fa; padding: 15px; border-radius: 10px; margin: 15px 0;">
                    <p style="margin: 5px 0; font-weight: bold; color: #333;">${account.name}</p>
                    <p style="margin: 5px 0; color: #666; font-size: 14px;">${account.gcashNumber}</p>
                    <p style="margin: 5px 0; color: #28a745; font-size: 12px;">Daily Limit: ₱${account.dailyRemaining.toLocaleString()} remaining</p>
                </div>
                
                <!-- QR Code -->
                <div style="border: 2px solid #1a73e8; padding: 15px; border-radius: 10px; margin: 15px 0;">
                    <img src="${account.qrImagePath}" alt="GCash QR Code" style="width: 200px; height: 200px;" onerror="handleQRError(this, '${account.gcashNumber}')">
                </div>
                
                <!-- Amount -->
                ${amount > 0 ? `
                    <div style="background: #e8f4fd; padding: 15px; border-radius: 8px; margin: 15px 0;">
                        <strong style="color: #1a73e8; font-size: 20px;">Amount: ₱${amount.toLocaleString()}</strong>
                    </div>
                ` : ''}
                
                <!-- Instructions -->
                <div style="background: #fff3cd; padding: 12px; border-radius: 8px; margin: 15px 0; text-align: left;">
                    <p style="margin: 5px 0; font-size: 14px; color: #856404;"><strong>Instructions:</strong></p>
                    <p style="margin: 5px 0; font-size: 13px; color: #856404;">1. Open your GCash app</p>
                    <p style="margin: 5px 0; font-size: 13px; color: #856404;">2. Tap "Send Money" or QR icon</p>
                    <p style="margin: 5px 0; font-size: 13px; color: #856404;">3. Scan the QR code above</p>
                    <p style="margin: 5px 0; font-size: 13px; color: #856404;">4. Enter ₱${amount.toLocaleString()} and send</p>
                </div>
                
                <!-- Action Buttons -->
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button onclick="openGCashApp()" style="flex: 1; background: #1a73e8; color: white; padding: 12px; border: none; border-radius: 8px; cursor: pointer; font-size: 14px;">Open GCash App</button>
                    <button onclick="selectDifferentAccount(${amount})" style="flex: 1; background: #6c757d; color: white; padding: 12px; border: none; border-radius: 8px; cursor: pointer; font-size: 14px;">Other Account</button>
                    <button onclick="closeGCashModal(this.closest('[style*=\"position: fixed\"]'))" style="flex: 1; background: #dc3545; color: white; padding: 12px; border: none; border-radius: 8px; cursor: pointer; font-size: 14px;">Close</button>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Also try to open GCash app automatically
    setTimeout(() => {
        openGCashApp();
    }, 1000);
}

// Handle QR image loading error
function handleQRError(img, gcashNumber) {
    img.style.display = 'none';
    img.insertAdjacentHTML('afterend', `
        <div style="width: 200px; height: 200px; border: 2px dashed #ccc; display: flex; align-items: center; justify-content: center; color: #666; font-size: 14px; text-align: center;">
            QR Code not available<br>
            Please send to:<br>
            <strong>${gcashNumber}</strong>
        </div>
    `);
}

// Open GCash app
function openGCashApp() {
    try {
        // Try different GCash deep links
        window.location.href = 'gcash://scan';
    } catch (error) {
        try {
            window.location.href = 'gcash://';
        } catch (e) {
            showAlert('Please install GCash app or open it manually', 'warning');
            // Fallback to app store
            window.open('https://play.google.com/store/apps/details?id=com.globe.gcash.android', '_blank');
        }
    }
}

// Select different GCash account
function selectDifferentAccount(amount) {
    // Close current modal
    const currentModal = document.querySelector('[style*="position: fixed"]');
    if (currentModal) {
        currentModal.remove();
    }
    
    // Fetch all accounts and show selection
    fetch('/api/gcash-accounts?include_limited=true', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        showAccountSelection(data.accounts, amount);
    })
    .catch(error => {
        showAlert('Failed to load other accounts', 'error');
    });
}

// Show account selection modal
function showAccountSelection(accounts, amount) {
    const modal = document.createElement('div');
    const accountsHtml = accounts.map((account, index) => {
        const isAvailable = account.status === 'active' && account.dailyRemaining >= amount;
        const statusColor = isAvailable ? '#28a745' : (account.dailyRemaining > 0 ? '#ffc107' : '#dc3545');
        const statusText = isAvailable ? 'Available' : (account.dailyRemaining > 0 ? 'Limited' : 'At Limit');
        
        return `
            <div style="border: 1px solid #ddd; border-radius: 8px; padding: 15px; margin: 10px 0; cursor: ${isAvailable ? 'pointer' : 'not-allowed'}; background: ${isAvailable ? '#f8fff8' : '#f8f9fa'};" 
                 onclick="${isAvailable ? `selectAccount(${index}, ${amount})` : ''}">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <strong>${account.name}</strong><br>
                        <small style="color: #666;">${account.gcashNumber}</small>
                    </div>
                    <div style="text-align: right;">
                        <span style="color: ${statusColor}; font-weight: bold; font-size: 12px;">${statusText}</span><br>
                        <small style="color: #666;">₱${account.dailyRemaining.toLocaleString()} left today</small>
                    </div>
                </div>
            </div>
        `;
    }).join('');
    
    modal.innerHTML = `
        <div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1001; display: flex; justify-content: center; align-items: center;">
            <div style="background: white; padding: 30px; border-radius: 15px; max-width: 400px; max-height: 80vh; overflow-y: auto;">
                <h3 style="margin: 0 0 20px 0; color: #1a73e8; text-align: center;">Select GCash Account</h3>
                <p style="text-align: center; color: #666; margin-bottom: 20px;">Amount: ₱${amount.toLocaleString()}</p>
                ${accountsHtml}
                <button onclick="this.closest('[style*=\"position: fixed\"]').remove()" 
                        style="width: 100%; background: #6c757d; color: white; padding: 12px; border: none; border-radius: 8px; cursor: pointer; margin-top: 20px;">
                    Cancel
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Store accounts data for selection
    window.gcashAccounts = accounts;
}

// Select specific account
function selectAccount(accountIndex, amount) {
    const account = window.gcashAccounts[accountIndex];
    
    // Close selection modal
    document.querySelector('[style*="position: fixed"][style*="z-index: 1001"]').remove();
    
    // Show payment modal for selected account
    displayGCashPayment(account, amount);
}

// Close GCash modal
function closeGCashModal(modal) {
    if (modal) {
        modal.remove();
    }
}

// Usage example:
// payWithGcash(500); // Will fetch accounts and show appropriate one for ₱500 payment

// Option 2: Show store QR code on screen for customer to scan
function payWithGcash(amount = 0) {
    // Your store's GCash details
    const storeGCashNumber = '09XXXXXXXXX'; // Replace with your GCash number
    const storeName = 'Your Store Name'; // Replace with your store name
    
    // Generate QR code using a library or show static QR image
    const qrCodeImageUrl = '/images/store-gcash-qr.png'; // Path to your QR code image
    
    // Create modal or popup to show QR code
    const qrModal = `
        <div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000; display: flex; justify-content: center; align-items: center;">
            <div style="background: white; padding: 20px; border-radius: 10px; text-align: center; max-width: 300px;">
                <h3>Scan to Pay</h3>
                <img src="${qrCodeImageUrl}" alt="GCash QR Code" style="width: 200px; height: 200px; margin: 10px 0;">
                <p><strong>${storeName}</strong></p>
                <p>${storeGCashNumber}</p>
                ${amount > 0 ? `<p style="color: #007bff; font-size: 18px; font-weight: bold;">Amount: ₱${amount}</p>` : ''}
                <button onclick="this.parentElement.parentElement.remove()" style="background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px;">Close</button>
            </div>
        </div>
    `;
    
    // Add modal to page
    document.body.insertAdjacentHTML('beforeend', qrModal);
    
    // Also try to open GCash app
    try {
        setTimeout(() => {
            window.location.href = 'gcash://';
        }, 1000);
    } catch (error) {
        console.log('Could not open GCash app');
    }
}

// Option 3: Simple approach - Open GCash scanner and show instructions
function payWithGcash(amount = 0) {
    // Try to open GCash QR scanner directly
    const gcashScannerLink = 'gcash://scan';
    
    try {
        // Open GCash scanner
        window.location.href = gcashScannerLink;
    } catch (error) {
        // Fallback: open GCash app main screen
        try {
            window.location.href = 'gcash://';
        } catch (e) {
            // If GCash app is not installed
            showAlert('Please install GCash app first', 'warning');
            return;
        }
    }
    
    // Show payment instructions
    const instructions = amount > 0 
        ? `Please use GCash scanner to scan our QR code and pay ₱${amount}`
        : 'Please use GCash scanner to scan our store QR code';
    
    showAlert(instructions, 'info');
}

// Alternative: Combined approach with QR display and app opening
function payWithGcashComplete(amount = 0, showQR = true) {
    const storeInfo = {
        name: 'Your Store Name',
        gcashNumber: '09XXXXXXXXX', // Replace with your actual GCash number
        qrImagePath: '/images/store-gcash-qr.png' // Path to your QR code image
    };
    
    if (showQR) {
        // Show QR code modal
        displayGCashQR(storeInfo, amount);
    }
    
    // Also try to open GCash app
    setTimeout(() => {
        try {
            window.location.href = 'gcash://scan';
        } catch (error) {
            try {
                window.location.href = 'gcash://';
            } catch (e) {
                console.log('GCash app not available');
            }
        }
    }, 500);
}

// Helper function to display QR code
function displayGCashQR(storeInfo, amount) {
    const modal = document.createElement('div');
    modal.innerHTML = `
        <div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000; display: flex; justify-content: center; align-items: center;" onclick="this.remove()">
            <div style="background: white; padding: 30px; border-radius: 15px; text-align: center; max-width: 320px;" onclick="event.stopPropagation()">
                <h3 style="margin: 0 0 15px 0; color: #1a73e8;">GCash Payment</h3>
                <div style="border: 2px solid #1a73e8; padding: 10px; border-radius: 10px; margin: 15px 0;">
                    <img src="${storeInfo.qrImagePath}" alt="GCash QR Code" style="width: 180px; height: 180px;">
                </div>
                <p style="margin: 10px 0; font-weight: bold;">${storeInfo.name}</p>
                <p style="margin: 5px 0; color: #666;">${storeInfo.gcashNumber}</p>
                ${amount > 0 ? `<div style="background: #e8f4fd; padding: 10px; border-radius: 8px; margin: 15px 0;"><strong style="color: #1a73e8; font-size: 18px;">Amount: ₱${amount.toLocaleString()}</strong></div>` : ''}
                <button onclick="this.closest('div').remove()" style="background: #1a73e8; color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; margin-top: 15px; font-size: 16px;">Done</button>
            </div>
        </div>
    `;
    document.body.appendChild(modal);
}

// Option 4: Complete payment integration with error handling
function payWithGcash(paymentData = {}) {
    const {
        amount = 0,
        merchantId = '',
        merchantName = 'Your Store',
        reference = '',
        description = 'Payment',
        successUrl = window.location.origin + '/payment-success',
        cancelUrl = window.location.origin + '/payment-cancel'
    } = paymentData;
    
    // Validate required data
    if (!amount || amount <= 0) {
        showAlert('Invalid payment amount', 'error');
        return;
    }
    
    // Create payment URL based on your GCash merchant integration
    const paymentParams = {
        amount: amount,
        merchant_id: merchantId,
        merchant_name: merchantName,
        reference: reference || 'REF-' + Date.now(),
        description: description,
        success_url: successUrl,
        cancel_url: cancelUrl
    };
    
    // If you have GCash merchant integration
    if (merchantId) {
        // Use your backend endpoint to create GCash payment
        fetch('/api/create-gcash-payment', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(paymentParams)
        })
        .then(response => response.json())
        .then(data => {
            if (data.payment_url) {
                // Redirect to GCash payment page
                window.location.href = data.payment_url;
            } else {
                throw new Error('Failed to create payment');
            }
        })
        .catch(error => {
            console.error('Payment error:', error);
            showAlert('Failed to initiate GCash payment', 'error');
        });
    } else {
        // Simple GCash app opening for manual payment
        const gcashAppLink = 'gcash://';
        
        try {
            window.location.href = gcashAppLink;
            showAlert(`Please pay ₱${amount} via GCash app`, 'info');
        } catch (error) {
            showAlert('Please install GCash app or visit gcash.com', 'warning');
            window.open('https://www.gcash.com/', '_blank');
        }
    }
}

// Usage examples:

// Simple GCash app opening
// payWithGcash();

// Payment with amount and details  
// payWithGcash({
//     amount: 500,
//     merchantName: 'Your Store Name',
//     reference: 'ORDER-12345',
//     description: 'Product purchase'
// });

// Just open GCash app with amount info
// function payWithGcash() {
//     const amount = 100; // Get this from your payment form
//     window.location.href = 'gcash://';
//     showAlert(`Please pay ₱${amount} using GCash app`, 'info');
// }