$('.branch-item-block').on('click', function (event) {
    const agencyModal = $('#branchInfoModal');

    $.ajax({
        url: $(this).data('route'),
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            let departments = '';

            $.each(data.departments, function(i, element) {
                departments += 
                    `<h6 class="ctt-fw">${element.name}</h6>
                    <div class="branch-contacts-list mb-4">
                        <div class="branch-contacts-item">
                            <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.5835 11.985V14.11C15.5843 14.3073 15.5439 14.5025 15.4649 14.6833C15.3858 14.864 15.2699 15.0263 15.1246 15.1597C14.9792 15.293 14.8076 15.3946 14.6207 15.4578C14.4338 15.521 14.2358 15.5444 14.0393 15.5267C11.8597 15.2898 9.76597 14.545 7.92643 13.3521C6.21497 12.2646 4.76396 10.8135 3.67643 9.10209C2.47933 7.25419 1.73435 5.15029 1.50184 2.96084C1.48414 2.76496 1.50742 2.56754 1.5702 2.38116C1.63297 2.19477 1.73387 2.02349 1.86647 1.87824C1.99907 1.73298 2.16045 1.61692 2.34036 1.53746C2.52027 1.45799 2.71475 1.41686 2.91143 1.41667H5.03643C5.38019 1.41329 5.71345 1.53502 5.97409 1.75917C6.23474 1.98333 6.40498 2.29461 6.45309 2.63501C6.54278 3.31505 6.70912 3.98277 6.94893 4.62542C7.04423 4.87895 7.06485 5.15449 7.00836 5.41938C6.95187 5.68427 6.82062 5.92742 6.63018 6.12001L5.73059 7.01959C6.73894 8.79293 8.20725 10.2612 9.98059 11.2696L10.8802 10.37C11.0728 10.1796 11.3159 10.0483 11.5808 9.99182C11.8457 9.93533 12.1212 9.95595 12.3748 10.0513C13.0174 10.2911 13.6851 10.4574 14.3652 10.5471C14.7093 10.5956 15.0235 10.7689 15.2481 11.0341C15.4728 11.2992 15.5921 11.6376 15.5835 11.985Z" stroke="#CF2929" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <a href="tel:${element.phone.replace(/\D/g,'')}">${element.phone}</a>
                        </div>
                        <div class="branch-contacts-item">
                            <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.83366 2.83334H14.167C14.9462 2.83334 15.5837 3.47084 15.5837 4.25V12.75C15.5837 13.5292 14.9462 14.1667 14.167 14.1667H2.83366C2.05449 14.1667 1.41699 13.5292 1.41699 12.75V4.25C1.41699 3.47084 2.05449 2.83334 2.83366 2.83334Z" stroke="#CF2929" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.5837 4.25L8.50033 9.20833L1.41699 4.25" stroke="#CF2929" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <a href="mailto:${element.email}">${element.email}</a>
                        </div>
                    </div>`
            });

            let schedules = '';
            $.each(data.schedules, function(i, element) {
                schedules += 
                `<div class="row mb-2">
                    <div class="col-3 ctt-fw">
                        ${element.days}
                    </div>
                    <div class="col-9">
                        ${(element.opening && element.closure) ? 
                            `Das ${element.opening?element.opening:'--:--'} às ${element.closure?element.closure:'--:--'}`
                        :`Fechado`}
                    </div>
                </div>`;
            });

            agencyModal.find('.modal-body').html(
                `<h1>${data.name}</h1>
                <h3>Veja abaixo mais detalhes e informações sobre a agência.</h3>
                ${departments}
                <hr/>
                <div class="branch-contacts-list">
                    <div class="branch-contacts-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="18" viewBox="0 0 16 16" fill="none" class="bi bi-geo-alt-fill">
                            <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"  stroke="#CF2929" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <h6 class="ctt-fw mb-0">Endereço</h6>
                    </div>
                </div>
                <div class="branch-contacts-list mb-4 mt-1">
                    <div class="branch-contacts-item">
                        <span>${data.address}</span>
                    </div>
                </div>
                <hr/>
                ${schedules.length?
                `<div class="branch-contacts-list mb-2 mt-4">
                    <div class="branch-contacts-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="18" fill="none" class="bi bi-calendar" viewBox="0 0 16 16">
                            <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z" stroke="#CF2929" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <h6 class="mb-0 ctt-fw"> Dias e Horários</h6>
                    </div>
                </div>
                ${schedules}`:``}
                `
            )
        }
    })

    agencyModal.modal('show');
});