document.addEventListener('DOMContentLoaded', function() {
    $('[data-toggle="tooltip"]').tooltip();

    $('[data-toggle="popover"]').popover();

    $('a[href*="#"]').on('click', function(e) {
        e.preventDefault();
        $('html, body').animate(
            {
                scrollTop: $($(this).attr('href')).offset().top,
            },
            500,
            'linear'
        );
    });
    
    $('form').on('submit', function() {
        const btn = $(this).find('button[type="submit"]');
        btn.prop('disabled', true);
        btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...');
    });
    
    $('.faq-question').on('click', function() {
        const faqItem = $(this).closest('.faq-item');
        faqItem.toggleClass('active');
        $('.faq-item').not(faqItem).removeClass('active');
    });
    
    $('#foto_profil').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#profile-preview').attr('src', e.target.result);
            }
            reader.readAsDataURL(file);
        }
    });
    
    function updateClock() {
        const now = new Date();
        const timeStr = now.toLocaleTimeString('id-ID');
        const dateStr = now.toLocaleDateString('id-ID', { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        });
        $('.real-time-clock').text(timeStr);
        $('.real-time-date').text(dateStr);
    }
    setInterval(updateClock, 1000);
    updateClock();
    
    $('.toast').toast({ delay: 5000 });
    $('.toast').toast('show');
    
    const animateOnScroll = function() {
        $('.animate-on-scroll').each(function() {
            const position = $(this).offset().top;
            const scroll = $(window).scrollTop();
            const windowHeight = $(window).height();
            
            if (scroll + windowHeight > position) {
                $(this).addClass('fade-in');
            }
        });
    };
    
    $(window).on('scroll', animateOnScroll);
    animateOnScroll();
    
    $('#logout-btn').on('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Konfirmasi Logout',
            text: 'Apakah Anda yakin ingin keluar?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#27667B',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Logout',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'logout.php';
            }
        });
    });
    
    $('.btn-confirm').on('click', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        Swal.fire({
            title: 'Konfirmasi Laporan',
            text: 'Apakah Anda yakin ingin mengirim laporan ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#27667B',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Kirim',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
    
    $('.btn-respond').on('click', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        Swal.fire({
            title: 'Konfirmasi Tanggapan',
            text: 'Apakah Anda yakin ingin menanggapi laporan ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#27667B',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Tanggapi',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
$(document).on('show.bs.modal', '.modal', function () {
    $('body').addClass('modal-open');
});

$(document).on('hidden.bs.modal', '.modal', function () {
    $('body').removeClass('modal-open');
    $('body').css('padding-right', '0');
});

function showAlert(type, message) {
    const alert = $(`
        <div class="alert alert-${type} alert-dismissible fade show position-fixed top-0 end-0 m-3 animate__animated animate__fadeInRight" 
             style="z-index: 1100; max-width: 400px;">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `);
    
    $('body').append(alert);
    
    setTimeout(() => {
        alert.addClass('animate__fadeOutRight');
        setTimeout(() => alert.remove(), 500);
    }, 5000);
}
document.getElementById('userDropdown').addEventListener('click', function() {
    console.log('Dropdown clicked');
});