$('.text-editor').each(function(i, el) {
    var el = $(this), id = 'texteditor-' + i, val = el.val(), height = 300;
    var div = $('<div/>').attr('id', id).css('height', height + 'px').html(val);
    el.addClass('hidden');
    el.parent().append(div);

    // Editor Options
    var toolbarOptions = [
        [{'font': []}],
        [{'size':['small',false,'large','huge']}],
        [{'header': [1,2,3,false,5,6,]}],
        ['bold', 'italic', 'underline', 'link'],
        [{'list': 'ordered'}, {'list': 'bullet'}],
        [{'indent': '-1'},{'indent': '+1'}],
        [{'direction': 'rtl'}],
        [{'script': 'sub'},{'script': 'super'},'strike','code-block', 'blockquote'],
        [{'align': []}, {'color': []}, {'background': []}],
        ['image','video','formula'],
        ['clean']
    ]

    var options = {
        debug: 'info',
        modules:{
            toolbar: toolbarOptions,
            history: {
                delay: 2000,
                maxStack: 500,
                userOnly: true
            }
        },
        theme: 'snow',
        placeholder: 'Write requirement...',
    }

    var quill = new Quill('#' + id, options);
    quill.on('text-change', function() {
        el.html(quill.container.firstChild.innerHTML)
    });
})
