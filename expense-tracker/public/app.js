// Modal controls
const modal = document.getElementById('modal');
function openModal(){ modal.style.display='block'; }
function closeModal(){ modal.style.display='none'; }
window.onclick = e => { if(e.target==modal) closeModal(); }

// Load dashboard data
async function loadDashboard(){
    const res = await fetch('../api/get_dashboard_data.php');
    const data = await res.json();
    if(data.status!=='success') return;

    // Populate category dropdown
    const select = document.querySelector('#addForm select') || document.createElement('select');
    select.innerHTML = '';
    data.categories.forEach(cat=>{
        const option = document.createElement('option');
        option.value = cat.id;
        option.textContent = cat.name;
        select.appendChild(option);
    });

    // Populate transactions table
    const tbody = document.querySelector('#transactionsTable tbody');
    tbody.innerHTML='';
    let totalIncome=0, totalExpense=0;
    data.transactions.forEach(tx=>{
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${tx.id}</td>
            <td>${tx.amount}</td>
            <td>${tx.type}</td>
            <td style="color:${tx.category_color}">${tx.category_name || ''}</td>
            <td>${tx.note||''}</td>
            <td>${tx.date}</td>
        `;
        tbody.appendChild(tr);

        if(tx.type==='income') totalIncome+=parseFloat(tx.amount);
        else totalExpense+=parseFloat(tx.amount);
    });

    document.getElementById('total-income').textContent = `₹${totalIncome.toFixed(2)}`;
    document.getElementById('total-expense').textContent = `₹${totalExpense.toFixed(2)}`;
    document.getElementById('balance').textContent = `₹${(totalIncome-totalExpense).toFixed(2)}`;
}

// Handle add form submission
document.getElementById('addForm').onsubmit = async function(e){
    e.preventDefault();
    const formData = new FormData(this);
    const res = await fetch('../api/add_category_transaction.php',{
        method:'POST', body: formData
    });
    const text = await res.text();
    alert(text);
    closeModal();
    loadDashboard();
    this.reset();
}


// Logout
function logout(){
    fetch('../api/logout.php').then(()=>window.location.href='index.html');
}

// Initial load
loadDashboard();
