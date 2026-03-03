#!/bin/bash
# Deploy all optimized files to production
# Run from: /home/javed/Desktop/javed/sghs/EX-SGHS-Registration/

HOST="ftp.ex-students-sghs.org"
USER="exsghs"
PASS="FEWly9zBnsALT"
REMOTE="/public_html"

lftp -u "$USER","$PASS" "$HOST" <<EOF
set ssl:verify-certificate no
set net:max-retries 3

# --- Controllers ---
put -O $REMOTE/app/Http/Controllers/ app/Http/Controllers/HomeController.php
put -O $REMOTE/app/Http/Controllers/ app/Http/Controllers/StudentRegistrationController.php
put -O $REMOTE/app/Http/Controllers/ app/Http/Controllers/AdminController.php
put -O $REMOTE/app/Http/Controllers/ app/Http/Controllers/ManageController.php

# --- .htaccess + compress script ---
put -O $REMOTE/ .htaccess
put -O $REMOTE/ compress_images.php

# --- Blade Views (lazy loading + pagination fixes) ---
put -O $REMOTE/resources/views/Home/ resources/views/Home/app.blade.php
put -O $REMOTE/resources/views/layouts/ resources/views/layouts/app.blade.php

# Admin views
put -O $REMOTE/resources/views/Admin/ resources/views/Admin/master.blade.php
put -O $REMOTE/resources/views/Admin/advertisement/ resources/views/Admin/advertisement/index.blade.php
put -O $REMOTE/resources/views/Admin/advertisement/ resources/views/Admin/advertisement/edit.blade.php
put -O $REMOTE/resources/views/Admin/event/ resources/views/Admin/event/index.blade.php
put -O $REMOTE/resources/views/Admin/event/ resources/views/Admin/event/edit.blade.php
put -O $REMOTE/resources/views/Admin/event/ resources/views/Admin/event/view.blade.php
put -O $REMOTE/resources/views/Admin/id-card/ resources/views/Admin/id-card/result.blade.php
put -O $REMOTE/resources/views/Admin/manage/ resources/views/Admin/manage/registered_student_edit.blade.php
put -O $REMOTE/resources/views/Admin/registration_report.blade.php resources/views/Admin/registration_report.blade.php
put -O $REMOTE/resources/views/Admin/teacher/ resources/views/Admin/teacher/teacher_info.blade.php
put -O $REMOTE/resources/views/Admin/donation/ resources/views/Admin/donation/donation_report.blade.php

# StudentRegistration views
put -O $REMOTE/resources/views/StudentRegistration/ resources/views/StudentRegistration/Login.blade.php
put -O $REMOTE/resources/views/StudentRegistration/ resources/views/StudentRegistration/user_dashboard.blade.php
put -O $REMOTE/resources/views/StudentRegistration/ resources/views/StudentRegistration/data_entry.blade.php
put -O $REMOTE/resources/views/StudentRegistration/ resources/views/StudentRegistration/br_list.blade.php
put -O $REMOTE/resources/views/StudentRegistration/ resources/views/StudentRegistration/br_panel.blade.php
put -O $REMOTE/resources/views/StudentRegistration/ resources/views/StudentRegistration/batchmates.blade.php
put -O $REMOTE/resources/views/StudentRegistration/ resources/views/StudentRegistration/registration_copy.blade.php
put -O $REMOTE/resources/views/StudentRegistration/ resources/views/StudentRegistration/admin_list.blade.php
put -O $REMOTE/resources/views/StudentRegistration/ resources/views/StudentRegistration/member_list.blade.php
put -O $REMOTE/resources/views/StudentRegistration/ resources/views/StudentRegistration/donation_form_profile.blade.php
put -O $REMOTE/resources/views/StudentRegistration/Manage/ resources/views/StudentRegistration/Manage/manage_member.blade.php
put -O $REMOTE/resources/views/StudentRegistration/Manage/ resources/views/StudentRegistration/Manage/donation_view.blade.php

# Other views
put -O $REMOTE/resources/views/BR/ resources/views/BR/edit_student_info.blade.php
put -O $REMOTE/resources/views/auth/ resources/views/auth/login.blade.php
put -O $REMOTE/resources/views/event/ resources/views/event/register.blade.php
put -O $REMOTE/resources/views/event/ resources/views/event/index.blade.php
put -O $REMOTE/resources/views/event/ resources/views/event/single.blade.php
put -O $REMOTE/resources/views/ resources/views/reg_end.blade.php
put -O $REMOTE/resources/views/ resources/views/public_admin_list.blade.php
put -O $REMOTE/resources/views/ resources/views/public_br_list.blade.php
put -O $REMOTE/resources/views/teacher/ resources/views/teacher/public_teacher_view.blade.php

bye
EOF

echo ""
echo "=== Deployment complete ==="
echo "Files deployed: 38"
