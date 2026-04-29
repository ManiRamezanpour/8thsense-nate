// jQuery(document).ready(function($) {
//     function initializeEventLoopScripts() {
// 		$("#eightthsense_event-loop .event-item").on("click", function (e) {
//     e.stopPropagation();
//     var $eventItem = $(this);
//     var isOpened = $eventItem.hasClass("opened");

//     $("#eightthsense_event-loop .event-item.opened")
//       .not(this)
//       .each(function () {
//         var $otherItem = $(this);
//         $otherItem.stop().animate({ "min-height": "550px" }, 750, function () {
//           $(this).css("min-height", "");
//         });
//         $otherItem.removeClass("data-show opened");
//         $otherItem.removeClass("opened");
//       });

//     if (!isOpened) {
//       $eventItem.stop().animate({ "min-height": "550px" }, 750);
//       $eventItem.addClass("opened");
//     } else {
//       $eventItem.stop().animate({ "min-height": "0" }, 750, function () {
//         $(this).css("min-height", "");
//       });
//       $eventItem.removeClass("data-show");
//       $eventItem.removeClass("opened");
//     }
//   });

//   $(".event-item #open-content").on("click", function (e) {
//     e.stopPropagation();
//     $(this).closest(".event-item").addClass("data-show");
//   });

//   $(".event-item #close-content").on("click", function (e) {
//     e.stopPropagation();
//     var $parentEventItem = $(this).closest(".event-item");
//     $parentEventItem.removeClass("data-show");
//   });
//     }

//     // Call the function on document ready
//     initializeEventLoopScripts();

//     $(document).on('click', '#eightthsense_event-months span', function() {
// 		$('#eightthsense_event-months span').removeClass('last-select');
// 		$(this).addClass('last-select');
//         var month = $(this).data('month');
//         var security = eventLoopAjax.security;

//         $('#eightthsense_event-loop').css('filter', 'blur(2px)');
//         $('#eightthsense_event-loop').append('<div class="loader"></div>');

//         jQuery.ajax({
//             url: eventLoopAjax.ajaxurl,
//             type: 'post',
//             data: {
//                 action: 'get_events_by_month',
//                 month: month,
//                 security: security
//             },
//             success: function(response) {
//                 $('#eightthsense_event-loop').css('filter', 'none');
//                 $('#eightthsense_event-loop .loader').remove();
//                 $('#eightthsense_event-loop').html(response);

//                 // Call the function again after AJAX success
//                 initializeEventLoopScripts();
//             }
//         });
//     });
// });
jQuery(document).ready(function($) {
    function initializeEventLoopScripts() {
        $("#eightthsense_event-loop .event-item").on("click", function (e) {
            e.stopPropagation();
            var $eventItem = $(this);
            var isOpened = $eventItem.hasClass("opened");

            $("#eightthsense_event-loop .event-item.opened")
                .not(this)
                .each(function () {
                    var $otherItem = $(this);
                    $otherItem.addClass("closing");
					$otherItem.stop().animate({ "min-height": "" }, 750 );
                    $otherItem.find('.event-preview').addClass("closing");
                    $otherItem.removeClass("data-show opened");
                });

            if (!isOpened) {
                $eventItem.addClass("opening");
				$eventItem.stop().animate({ "min-height": "550px" }, 750);
                $eventItem.find('.event-preview').addClass("opening");
            } else {
				$eventItem.stop().animate({ "min-height": "0" }, 750, function () {
				  $(this).css("min-height", "");
			    });
                $eventItem.removeClass("data-show opened");
            }
        });

        $(".event-item #open-content").on("click", function (e) {
            e.stopPropagation();
            $(this).closest(".event-item").addClass("data-show");
        });

        $(".event-item #close-content").on("click", function (e) {
            e.stopPropagation();
            var $parentEventItem = $(this).closest(".event-item");
            $parentEventItem.removeClass("data-show");
        });

        // Add transition end listener to handle smooth opening and closing
        $("#eightthsense_event-loop .event-item").on("transitionend", function(e) {
            if ($(this).hasClass("opening")) {
                $(this).removeClass("opening");
                $(this).find('.event-preview').removeClass("opening");
                $(this).addClass("opened");
            } else if ($(this).hasClass("closing")) {
                $(this).removeClass("closing");
                $(this).find('.event-preview').removeClass("closing");
            }
        });
    }

    // Call the function on document ready
    initializeEventLoopScripts();

    $(document).on('click', '#eightthsense_event-months span', function() {
        $('#eightthsense_event-months span').removeClass('last-select');
        $(this).addClass('last-select');
        var month = $(this).data('month');
        var security = eventLoopAjax.security;

        $('#eightthsense_event-loop').css('filter', 'blur(2px)');
        $('#eightthsense_event-loop').append('<div class="loader"></div>');

        jQuery.ajax({
            url: eventLoopAjax.ajaxurl,
            type: 'post',
            data: {
                action: 'get_events_by_month',
                month: month,
                security: security
            },
            success: function(response) {
                $('#eightthsense_event-loop').css('filter', 'none');
                $('#eightthsense_event-loop .loader').remove();
                $('#eightthsense_event-loop').html(response);

                // Call the function again after AJAX success
                initializeEventLoopScripts();
            },
            error: function(xhr, status, error) {
                console.error('AJAX error: ', error);
                $('#eightthsense_event-loop').css('filter', 'none');
                $('#eightthsense_event-loop .loader').remove();
            }
        });
    });
});
