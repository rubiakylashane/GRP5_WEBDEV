<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Ukay Ukay</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="./css/homepage.css">
    <link rel="stylesheet" href="./css/contact.css">
    <link rel="stylesheet" href="./css/ui-consistency.css">
</head>
<body class="contact-page">

    <!-- NAVBAR (navigation icons only; logout lives in the profile page) -->
    <header class="navbar solid-bg">
        <div class="nav-left">
            <a href="./index.php"><img src="./images/logo.png" alt="Ukay Ukay" class="brand-logo"></a>
        </div>
        <div class="nav-right">
            <a href="./index.php" class="icon-btn" aria-label="Home"><i class="fa-solid fa-house"></i></a>
            <a data-nav-cart href="./shoppingcart.php" class="icon-btn" id="navCart" aria-label="Cart"><i class="fa-solid fa-bag-shopping"></i></a>
            <a data-nav-profile href="./ordermanagement.php" class="icon-btn" id="navProfile" aria-label="My account"><i class="fa-regular fa-user"></i></a>
        </div>
    </header>

    <section class="contact-hero">
        <h1>CONTACT US</h1>
        <p>Questions about an order, an item, or your account? Send us a message and we'll get back to you.</p>
    </section>

    <main class="contact-wrap">

        <div>
            <!-- ========== FORM (guests + customers) ========== -->
            <section class="c-card" id="formCard">
                <h2>SEND A MESSAGE</h2>
                <p class="sub">Fields marked * are required.</p>

                <div class="c-notice" id="guestNotice" style="display:none;">
                    <i class="fa-solid fa-circle-info"></i>
                    <div>You're browsing as a guest. <a href="#" id="guestLoginLink">Log in</a> to have our replies saved to your account, or just fill in your email below and we'll reply there.</div>
                </div>

                <form id="contactForm" novalidate>
                    <div class="c-row">
                        <div class="c-field">
                            <label for="cName">NAME *</label>
                            <input id="cName" type="text" maxlength="150" autocomplete="name" placeholder="Your full name">
                        </div>
                        <div class="c-field">
                            <label for="cEmail">EMAIL *</label>
                            <input id="cEmail" type="email" maxlength="150" autocomplete="email" placeholder="you@example.com">
                        </div>
                    </div>
                    <div class="c-row">
                        <div class="c-field">
                            <label for="cTopic">TOPIC</label>
                            <select id="cTopic">
                                <option>General</option>
                                <option>Order</option>
                                <option>Product</option>
                                <option>Account</option>
                                <option>Feedback</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="c-field">
                            <label for="cSubject">SUBJECT *</label>
                            <input id="cSubject" type="text" maxlength="150" placeholder="What is this about?">
                        </div>
                    </div>
                    <div class="c-field">
                        <label for="cMessage">MESSAGE *</label>
                        <textarea id="cMessage" maxlength="2000" placeholder="Tell us how we can help..."></textarea>
                        <div class="c-count"><span id="cCount">0</span> / 2000</div>
                    </div>

                    <!-- honeypot: hidden from people, bots fill it in -->
                    <div class="c-hp" aria-hidden="true">
                        <label>Website <input type="text" id="cWebsite" tabindex="-1" autocomplete="off"></label>
                    </div>

                    <p class="c-error" id="cError" role="alert"></p>
                    <button type="submit" class="c-btn" id="cSubmit">SEND MESSAGE</button>
                </form>
            </section>

            <!-- ========== SUCCESS STATE ========== -->
            <section class="c-card c-success" id="successCard" style="display:none;">
                <i class="fa-solid fa-circle-check"></i>
                <h3>Message sent!</h3>
                <p id="successText">Thanks for reaching out. We'll reply as soon as we can.</p>
                <button type="button" class="c-btn dark" id="againBtn">SEND ANOTHER MESSAGE</button>
            </section>

            <!-- ========== ADMIN VIEW ========== -->
            <section class="c-card" id="adminCard" style="display:none;">
                <h2>CUSTOMER MESSAGES</h2>
                <p class="sub">You're signed in as an admin, so messages from customers and guests arrive in your inbox.</p>
                <div class="c-admin-box">
                    <div class="num" id="adminNewCount">-</div>
                    <p>new message(s) waiting</p>
                    <a href="./adminmessages.php" class="c-btn">OPEN MESSAGE INBOX</a>
                </div>
            </section>

            <!-- ========== MY MESSAGES (customers only) ========== -->
            <section class="c-card" id="historyCard" style="display:none;">
                <h2>MY MESSAGES</h2>
                <p class="sub">Your previous messages and our replies.</p>
                <div id="historyList"><div class="c-empty">Loading...</div></div>
            </section>
        </div>

        <aside>
            <section class="c-card">
                <h2>GET IN TOUCH</h2>
                <p class="sub">Other ways to reach the shop.</p>
                <div class="c-info-item">
                    <i class="fa-regular fa-envelope"></i>
                    <div><strong>EMAIL</strong><a href="mailto:<?php echo htmlspecialchars(CONTACT_EMAIL, ENT_QUOTES); ?>"><?php echo htmlspecialchars(CONTACT_EMAIL, ENT_QUOTES); ?></a></div>
                </div>
                <div class="c-info-item">
                    <i class="fa-brands fa-instagram"></i>
                    <div><strong>INSTAGRAM</strong><span>@UKAY.OFFICIAL</span></div>
                </div>
                <div class="c-info-item">
                    <i class="fa-regular fa-clock"></i>
                    <div><strong>RESPONSE TIME</strong><span>We reply within 1-2 business days.</span></div>
                </div>
            </section>
        </aside>
    </main>

    <footer class="main-footer">
        <div class="footer-links">
            <a href="#">PRIVACY POLICY</a>
            <a href="./faqs.php">FAQS</a>
            <a href="./contact.php">CONTACT US</a>
        </div>
        <div class="footer-socials">
            <a href="#"><i class="fa-solid fa-globe"></i></a>
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
        </div>
        <p class="copyright">© Ukay 2026</p>
    </footer>

    <script src="./js/notify.js"></script>
    <script>
    (function () {
        var token  = sessionStorage.getItem('authToken');
        var userId = sessionStorage.getItem('currentUserId');
        var role   = (sessionStorage.getItem('currentUserRole') || '').toLowerCase();
        var fullName = sessionStorage.getItem('currentUserFullName') || '';
        var email    = sessionStorage.getItem('currentUserEmail') || '';
        var loggedIn = Boolean(token && userId);
        var isAdmin  = loggedIn && role === 'admin';
        var isCustomer = loggedIn && !isAdmin;

        function $(id) { return document.getElementById(id); }
        function show(id, on) { $(id).style.display = on ? '' : 'none'; }
        function esc(v) { return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); }
        function authHeaders() { return token ? { 'Authorization': 'Bearer ' + token } : {}; }
        function loginUrl() { return './login.php?next=' + encodeURIComponent('./contact.php'); }

        // ---------- navbar ----------
        if (!loggedIn) {
            // Profile / cart need an account: send guests to log in, then bring them back to where they were going.
            $('navProfile').href = './login.php?next=' + encodeURIComponent('./ordermanagement.php');
            $('navCart').href = './login.php?next=' + encodeURIComponent('./shoppingcart.php');
            $('guestLoginLink').href = loginUrl();
        }
        if (isAdmin) $('navProfile').href = './admin.php';

        // ---------- which panels to show ----------
        if (isAdmin) {
            show('formCard', false);
            show('adminCard', true);
            fetch('/api/admin/stats', { headers: authHeaders() })
                .then(function (r) { if (!r.ok) throw 0; return r.json(); })
                .then(function (s) { $('adminNewCount').textContent = String(s.newMessages || 0); })
                .catch(function () { $('adminNewCount').textContent = '-'; });
        } else if (isCustomer) {
            $('cName').value = fullName;  $('cName').readOnly = true;
            $('cEmail').value = email;    $('cEmail').readOnly = true;
            show('historyCard', true);
            loadHistory();
        } else {
            show('guestNotice', true);
        }

        // ---------- form ----------
        var msg = $('cMessage');
        msg.addEventListener('input', function () { $('cCount').textContent = String(msg.value.length); });

        function setError(t) { $('cError').textContent = t || ''; }

        // Name: letters only (same rule as the registration form). Numbers and symbols are
        // removed as the guest types; the full check runs again on submit.
        function nameProblem(value) {
            if (!value) return 'Please enter your name.';
            if (/\d/.test(value)) return 'Name cannot contain numbers.';
            if (!/^\p{L}[\p{L}\p{M}'\u2019.\- ]*$/u.test(value)) {
                return "Name can only use letters, spaces, apostrophes ('), hyphens (-) and periods, and must start with a letter.";
            }
            if ((value.match(/\p{L}/gu) || []).length < 2) return 'Name must have at least 2 letters.';
            if (/['\u2019.\-]{2,}/.test(value)) return 'Name has repeated punctuation.';
            if (/(\p{L})\1{3,}/iu.test(value)) return 'Name does not look like a real name.';
            return '';
        }
        $('cName').addEventListener('input', function () {
            if (this.readOnly) return;
            var clean = this.value.replace(/[^\p{L}\p{M}'\u2019.\- ]/gu, '');
            if (clean !== this.value) {
                this.value = clean;
                setError('Name can only contain letters.');
            } else if ($('cError').textContent.indexOf('Name') === 0) {
                setError('');
            }
        });

        $('contactForm').addEventListener('submit', function (e) {
            e.preventDefault();
            setError('');
            var name = $('cName').value.trim(), mail = $('cEmail').value.trim(),
                subject = $('cSubject').value.trim(), message = msg.value.trim();

            var nameErr = nameProblem(name);
            if (nameErr)  { $('cName').focus(); return setError(nameErr); }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(mail)) return setError('Please enter a valid email address.');
            if (!subject) return setError('Please add a subject.');
            if (message.length < 10) return setError('Please write a little more (at least 10 characters).');

            var btn = $('cSubmit');
            btn.disabled = true; btn.textContent = 'SENDING...';

            fetch('/api/contact', {
                method: 'POST',
                headers: Object.assign({ 'Content-Type': 'application/json' }, authHeaders()),
                body: JSON.stringify({
                    name: name, email: mail, topic: $('cTopic').value,
                    subject: subject, message: message, website: $('cWebsite').value
                })
            }).then(function (res) {
                if (!res.ok) return res.text().then(function (t) { throw new Error(t || 'Could not send your message.'); });
                return res.json();
            }).then(function () {
                show('formCard', false);
                show('successCard', true);
                $('successText').textContent = isCustomer
                    ? "Thanks for reaching out. Our reply will show up under My Messages below and in your notifications."
                    : "Thanks for reaching out. We'll reply to " + mail + " as soon as we can.";
                if (isCustomer) loadHistory();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }).catch(function (err) {
                setError(err.message || 'Could not send your message.');
            }).then(function () {
                btn.disabled = false; btn.textContent = 'SEND MESSAGE';
            });
        });

        $('againBtn').addEventListener('click', function () {
            $('cSubject').value = ''; msg.value = ''; $('cCount').textContent = '0';
            if (!loggedIn) { $('cMessage').value = ''; }
            show('successCard', false);
            show('formCard', true);
        });

        // ---------- customer history ----------
        function fmt(d) { return d ? new Date(d).toLocaleString() : ''; }
        function loadHistory() {
            fetch('/api/contact/user/' + encodeURIComponent(userId), { headers: authHeaders() })
                .then(function (r) {
                    if (r.status === 401 || r.status === 403) {
                        // token expired: treat as logged out
                        sessionStorage.clear();
                        window.location.href = loginUrl();
                        throw 0;
                    }
                    if (!r.ok) throw 0;
                    return r.json();
                })
                .then(function (list) {
                    var box = $('historyList');
                    if (!list.length) { box.innerHTML = '<div class="c-empty">You haven\'t sent us any messages yet.</div>'; return; }
                    box.innerHTML = list.map(function (m) {
                        return '<div class="c-msg">' +
                            '<div class="c-msg-head"><div><strong>' + esc(m.subject) + '</strong><small>' + esc(m.topic) + ' &middot; ' + esc(fmt(m.createdAt)) + '</small></div>' +
                            '<span class="c-tag ' + esc(m.status) + '">' + esc(m.status) + '</span></div>' +
                            '<div class="c-msg-body">' + esc(m.message) + '</div>' +
                            (m.adminReply ? '<div class="c-reply"><b>REPLY FROM UKAY UKAY &middot; ' + esc(fmt(m.repliedAt)) + '</b>' + esc(m.adminReply) + '</div>' : '') +
                            '</div>';
                    }).join('');
                })
                .catch(function () {
                    $('historyList').innerHTML = '<div class="c-empty">Could not load your messages right now.</div>';
                });
        }
    })();
    </script>
<script src="./js/cart-badge.js"></script>
<script src="./js/notifications.js"></script>
<script src="./js/privacy-policy.js"></script>
</body>
</html>