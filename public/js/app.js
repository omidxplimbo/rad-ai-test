$(".arguments").on("change", function() {
    var dataId = $(this).attr("data-process");
    var fixed = $(this).attr("data-fixed") ?? false;
    if (this.value) {
        $.ajax({
            type: "GET",
            url: `/variables/argument/${this.value}?fixed=${fixed}`,
            data: {
                business_process_id: dataId
            },
            success: function(items) {
                if (items.arguments) {
                    let processesViewHtml = "";

                    $.each(items.processes, function(p, process) {
                        processesViewHtml += `<option value="dynamic_${
                            process.id
                        }">&nbsp;&nbsp;&nbsp; - ${
                            process.name
                        }</option>`;
                    });

                    let argumentHtml = "";
                    

                    $.each(items.arguments, function(i, argument) {

                        const val = argument.value != undefined ? argument.value  : ""

                        argumentHtml += `<div class="row">
                            <input type="hidden" name="variables[${
                                argument.name
                            }][id]" value="${
                            argument.id
                        }" />
                            <div class="col-md-4">
                                <label>نوع فیلد</label>
                                <select id="${
                                    argument.name
                                }_select" name="variables[${
                            argument.name
                        }][type]" data-value="${
                            argument.type
                        }" class="form-control dynamicTypes">
                                
                                    <option value="" >انتخاب کنید</option>

                                    <optgroup label="انتخاب از اطلاعات کسب و کار"></optgroup>
                                    
                                    <option value="name">نام</option>
                                    <option value="website">وبسایت</option>
                                    <option value="panel">پنل</option>
                                    <option value="footer">فوتر</option>
                                    <option value="slug">نام انگلیسی</option>
                                    <option value="full_name">نام کامل</option>
                                    <option value="api_token"> توکن (ApiToken)</option>
                                    <option value="client_id">کلاینت (ClientId)</option>
                                    <option value="client_secret">کلاینت سکرت (ClientSecret)</option>
                                    <option value="environment">آدرس محیط اجرا (Environment)</option>

                                    <optgroup label="انتخاب از سرویس‌ها"></optgroup>
                                    ${processesViewHtml}

                                    <option value="default">سایر</option>
                                    <option value="file">فایل</option>
                                </select>
                            </div>
                            <div class="col-md-8">
                            <div class="form-group">
                                <label>مقدار ${
                                    argument.name
                                }</label>
                                <input type="text" name="variables[${
                                    argument.name
                                }][value]" value="${val}" class="form-control">
                            </div>
                            </div>
                        </div>`;
                    });
                    $("#argument").html(argumentHtml);
                    $("select").each(function() {
                        const dataValue = $(this).data("value");
                        if (dataValue) {
                            $(this).val(dataValue);
                        }
                    });
                }
            }
        });
    }
});

$(".arguments").trigger("change");


