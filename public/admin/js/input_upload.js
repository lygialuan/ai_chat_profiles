var adminInputUpload = function () {

    function readURL(input) {
        if (input.files && input.files[0]) {

            var reader = new FileReader();

            reader.onload = function (e) {
                $('#uploadedImage').attr('src', e.target.result);
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    var initInputUpload = function (elementInput) {
        $(elementInput).change(function () {
            readURL(this);
        });
    }

    return {
        initInputUpload: initInputUpload
    };
}();