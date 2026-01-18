.profile-wrapper {
    position: relative;
}

.profile-box {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}

.profile-box img {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #3498db;
}



.profile-box i {
    font-size: 18px;
    color: #555;
}

/* MENU DÉROULANT */
.profile-menu {
    position: absolute;
    top: 55px;
    right: 0;
    width: 170px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    display: none;
    flex-direction: column;
    overflow: hidden;
    z-index: 1000;
}

.profile-menu a {
    padding: 12px 15px;
    text-decoration: none;
    color: #333;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: 0.25s;
}

.profile-menu a:hover {
    background: #3498db;
    color: white;
}
<p><strong>Password :</strong> <span id="profile_motdepasse"><?= htmlspecialchars($motdepasse_session) ?></span></p>
