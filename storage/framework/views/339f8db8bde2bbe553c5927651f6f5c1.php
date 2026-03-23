    
<script src="<?php echo e(asset('assets/libs/jsvectormap/jsvectormap.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/libs/jsvectormap/maps/world.js')); ?>"></script>


<script src="<?php echo e(asset ('static/assets/sweetalert/sweetalert2.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset ('static/assets/sweetalert/sweetalert2.js')); ?>" type="text/javascript"></script>

<?php echo $__env->yieldPushContent('scripts'); ?>
<script>
    function logout_modal_show(){
         Swal.fire({
                title: 'Signout',
                text: "Confirm Signout?",
                icon: 'question',
                showCancelButton: true,
                allowOutsideClick: false,
                // footer: '<a href="https://groxels.com" target="_blank">Powered By Groxel Services and Solutions LTD</a>',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Confirm'
                }).then((result) => {
                if (result.isConfirmed) {
                    // var url = '<?php echo e(route('logout')); ?>'
                    //  window.location.replace(url);
                }
                })
    }


    function showSweetAlert2(type, title, text) {
                Swal.fire({
                    icon: type,
                    title: title,
                    text: text,
                //   footer: '<a href="https://groxels.com" target="_blank">Powered By Groxel Services and Solutions LTD</a>',
                    allowOutsideClick: false,
                    showDenyButton: false,
                    confirmButtonColor: '#3085d6',
                    showCancelButton: false,
                    confirmButtonText: `Quit Event`
                });
            }


</script>

<script type="text/javascript">
        window.onload = function() {
            if (typeof history.pushState === "function") {
                history.pushState("jibberish", null, null);
                window.onpopstate = function() {
                    history.pushState('newjibberish', null, null);
                };
            } else {
                var ignoreHashChange = true;
                window.onhashchange = function() {
                    if (!ignoreHashChange) {
                        ignoreHashChange = true;
                        window.location.hash = Math.random();
                    } else {
                        ignoreHashChange = false;
                    }
                };
            }
        }
    </script>
    <script>
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            $("body").on("contextmenu", function() {
                // return false;
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('body').bind('cut copy paste', function(e) {
                // e.preventDefault();
            });

        });
    </script><?php /**PATH D:\homehub\resources\views/layouts/scripts.blade.php ENDPATH**/ ?>