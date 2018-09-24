// This script is loaded both on the frontend page and in the Visual Builder.

jQuery(function($) {
	var diviSupremeTyping = $(".dsm-typing-effect .dsm-typing");
	if ($(".dsm-typing-effect").length) {
		$(diviSupremeTyping).each(function(index, value) {
			var string = $(this).data('dsm-typing-strings'),
            convertstring = string.split('|'),
            typingloop = $(this).data('dsm-typing-loop'),
            typingSpeed = parseFloat($(this).data('dsm-typing-speed'), 10),
            typingbackdelay = parseFloat($(this).data('dsm-typing-backdelay'), 10),
            typingbackSpeed = parseFloat($(this).data('dsm-typing-backspeed'), 10),
            element = this;

            var typedSetting = {
	            strings: convertstring,
	            loop: typingloop,
	            typeSpeed: typingSpeed,
	            backSpeed: typingbackSpeed,
	            backDelay: typingbackdelay,
	            contentType: 'html'
	        }

	        var typed = '';
	        typed = new Typed(element, typedSetting);
		});
	}
});
