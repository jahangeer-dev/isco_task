const CSRF_TOKEN = document
    .querySelector('meta[name="csrf-token"]')
    .getAttribute('content');

$(document).ready(function () {

    // GLOBAL AJAX SECURITY HANDLER
    $(document).ajaxError(function (event, xhr) {

        if (xhr.status === 401) {
            alert("Session expired. Please login again.");
            window.location.href = "../../pages/login.php";
        }

        if (xhr.status === 403) {
            alert("Security error. Please refresh.");
            location.reload();
        }
    });

});
function handleSecurityErrors(res) {
    if (!res) return false;

    if (res.message === "Session expired. Please login again.") {
        //alert(res.message);
        window.location.href = "../../pages/login.php";
        return true;
    }

    if (res.message === "Invalid CSRF token") {
        //alert("Security error. Please refresh the page.");
        location.reload();
        return true;
    }

    return false;
}

// OPEN / CLOSE DROPDOWN
$(document).on('click', '.dropdown-selected', function (e) {
    e.stopPropagation();
   let dropdown = $(this).closest(".dropdown");

    // Close others
    $(".dropdown-list").not(dropdown.find(".dropdown-list")).slideUp(150);

    // Toggle this one
    dropdown.find(".dropdown-list").slideToggle(150);
});

// SELECT OPTION
$(document).on("click", ".dropdown-list div", function (e) {
    e.stopPropagation();

    let value = $(this).data("value");
    let text = $(this).text();
    let dropdown = $(this).closest(".dropdown");

    dropdown.find(".dropdown-selected").text(text);
    dropdown.attr("data-selected", value);

    dropdown.find(".dropdown-list").slideUp(150);

    // ALSO update hidden input automatically (pro method)
    let name = dropdown.data("name");
    $("#" + name).val(value);
});

// CLOSE WHEN CLICK OUTSIDE
$(document).on("click", function () {
    $(".dropdown-list").slideUp(150);
});


// This function makes the dropdown to select by passing name of the dropdown and Value need to be selected
function setCustomDropdownValue(name, value) {
    let dd = $('.dropdown[data-name="'+name+'"]');
    let opt = dd.find('.dropdown-list div[data-value="'+value+'"]');

    if (opt.length) {
        dd.find('.dropdown-selected').text(opt.text());
        dd.attr("data-selected", value);
        $("#"+name).val(value);
    }
}


// Load the dropdown  while loading the page 
function loadAjaxDropdown($dropdown) {
    
    let name        = $dropdown.data("name");
    let url         = $dropdown.data("url");
    let param       = $dropdown.data("urlparam");
    let placeholder = $dropdown.data("placeholder");
    
    $.ajax({
        url: url,
        type: "POST",
        data: { val: param, _: Date.now(), csrf_token: CSRF_TOKEN },
        dataType: "json",
        success: function (res) {

            let html = `<div data-value="">${placeholder}</div>`;

            $.each(res.list, function (i, item) {
               // let active = (item.id == res.selected) ? 'active' : '';
                html += `<div data-value="${item.id}">
                            ${item.text}
                         </div>`;
            });

            $dropdown.find(".dropdown-list").html(html);
           
        }
    });

    
}

function formatSalary(value) {
    return value.toString().replace(/\.0+$/, '').replace(/(\.\d*[1-9])0+$/, '$1');
}