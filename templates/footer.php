</main>

<footer class="bg-white border-t border-gray-200 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <p class="text-center text-sm text-gray-500 font-medium">
            &copy; <?= date('Y') ?>. All rights reserved by BABY.
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_SESSION['alert'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: '<?= $_SESSION['alert']['icon'] ?>', // ประเภท: success, warning, error, info
                title: '<?= $_SESSION['alert']['title'] ?>', // หัวข้อ
                text: '<?= $_SESSION['alert']['text'] ?>', // รายละเอียด
                confirmButtonText: 'ตกลง',
                confirmButtonColor: '#3b82f6'
            });
        });

        function confirmReg(event, form, courseCode) {
            // หยุดการส่งฟอร์มแบบเดิมๆ ไว้ก่อน
            event.preventDefault();

            // โชว์ SweetAlert2 แบบมีให้กด ตกลง / ยกเลิก
            Swal.fire({
                title: 'ยืนยันการลงทะเบียน?',
                text: "คุณต้องการลงทะเบียนวิชา " + courseCode + " ใช่หรือไม่?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3b82f6', // สีฟ้า Tailwind
                cancelButtonColor: '#9ca3af', // สีเทา Tailwind
                confirmButtonText: 'ยืนยันลงทะเบียน',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                // ถ้าผู้ใช้กดปุ่มตกลง ค่อยสั่งให้ฟอร์มทำงานต่อ
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>
    <?php unset($_SESSION['alert']); ?>
<?php endif; ?>
</body>
<script>
    function confirmReg(event, form, courseCode) {
        // หยุดการส่งฟอร์มแบบเดิมๆ ไว้ก่อน
        event.preventDefault();

        // โชว์ SweetAlert2 แบบมีให้กด ตกลง / ยกเลิก
        Swal.fire({
            title: 'ยืนยันการลงทะเบียน?',
            text: "คุณต้องการลงทะเบียนวิชา " + courseCode + " ใช่หรือไม่?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2ece41', // สีฟ้า Tailwind
            cancelButtonColor: '#9ca3af', // สีเทา Tailwind
            confirmButtonText: 'ยืนยันลงทะเบียน',
            cancelButtonText: 'ยกเลิก'
        }).then((result) => {
            // ถ้าผู้ใช้กดปุ่มตกลง ค่อยสั่งให้ฟอร์มทำงานต่อ
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }

    function confirmDelete(event, formElement) {
        // 1. หยุดการส่งฟอร์มไว้ก่อน
        event.preventDefault();

        // 2. ดึงข้อมูลวิชาที่จะถอน
        let code = formElement.querySelector('input[name="course_code"]').value;
        let name = formElement.querySelector('input[name="course_name"]').value;

        // 3. โชว์กล่องยืนยันสีแดง (เตือนภัย)
        Swal.fire({
            title: 'ยืนยันการถอนวิชา?',
            text: "คุณต้องการถอนวิชา (" + code + ") " + name + " ใช่หรือไม่?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444', // สีแดง (Danger)
            cancelButtonColor: '#9ca3af',
            confirmButtonText: 'ยืนยันการถอน',
            cancelButtonText: 'ยกเลิก',
            reverseButtons: true // สลับฝั่งปุ่มเพื่อให้ "ยกเลิก" อยู่ซ้าย "ยืนยัน" อยู่ขวา
        }).then((result) => {
            if (result.isConfirmed) {
                // 4. ถ้ากดยืนยัน ค่อยส่งฟอร์ม
                formElement.submit();
            }
        });

        return false;
    }
</script>

</html>