    </div><!-- /page-content -->
</main>

<!-- Toast -->
<div class="toast" id="toast"></div>

<script>
// Clock
function updateClock() {
    var now = new Date();
    var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    var d = months[now.getMonth()] + ' ' + String(now.getDate()).padStart(2,'0') + ', ' + now.getFullYear() + ' ' + 
            String(now.getHours()).padStart(2,'0') + ':' + String(now.getMinutes()).padStart(2,'0');
    document.getElementById('clock').textContent = d;
}
setInterval(updateClock, 30000);

// Toast notification
function showToast(message, type) {
    type = type || 'success';
    var toast = document.getElementById('toast');
    toast.textContent = message;
    toast.className = 'toast ' + type + ' show';
    setTimeout(function() {
        toast.className = 'toast';
    }, 3000);
}

// API helper
function apiRequest(url, method, data, callback) {
    var xhr = new XMLHttpRequest();
    xhr.open(method, '<?php echo BASE_URL; ?>' + url, true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            var response = null;
            try { response = JSON.parse(xhr.responseText); } catch(e) {}
            callback(xhr.status, response);
        }
    };
    xhr.send(data ? JSON.stringify(data) : null);
}
</script>

</body>
</html>
