var propertiesData = [
  {
    "COD":       "0034556",
    "Cidade":   "São Paulo",
    "Bairro":     "Santana",
    "Proprietário": "João Ferreira",
    "Unidade":     "Santana",
    "Tipo":       "Apartamento",
    "Para":       "Venda",
    "Status":       "Ativo",
  },
  {
    "COD":       "0021510",
    "Cidade":   "Caraguatatuba",
    "Bairro":     "Indaiá",
    "Proprietário": "José da Cunha",
    "Unidade":     "Caraguatatuba",
    "Tipo":       "Casa",
    "Para":       "Locação",
    "Status":       "Ativo",
  },  
  {
    "COD":       "0021510",
    "Cidade":   "Caraguatatuba",
    "Bairro":     "Indaiá",
    "Proprietário": "José da Cunha",
    "Unidade":     "Caraguatatuba",
    "Tipo":       "Casa",
    "Para":       "Locação",
    "Status":       "Ativo",
  },  
  {
    "COD":       "0021510",
    "Cidade":   "Caraguatatuba",
    "Bairro":     "Indaiá",
    "Proprietário": "José da Cunha",
    "Unidade":     "Caraguatatuba",
    "Tipo":       "Casa",
    "Para":       "Locação",
    "Status":       "Ativo",
  },
  {
    "COD":       "0021510",
    "Cidade":   "Caraguatatuba",
    "Bairro":     "Indaiá",
    "Proprietário": "José da Cunha",
    "Unidade":     "Caraguatatuba",
    "Tipo":       "Casa",
    "Para":       "Locação",
    "Status":       "Ativo",
  },
  {
    "COD":       "0021510",
    "Cidade":   "Caraguatatuba",
    "Bairro":     "Indaiá",
    "Proprietário": "José da Cunha",
    "Unidade":     "Caraguatatuba",
    "Tipo":       "Casa",
    "Para":       "Locação",
    "Status":       "Ativo",
  },
  {
    "COD":       "0021510",
    "Cidade":   "Caraguatatuba",
    "Bairro":     "Indaiá",
    "Proprietário": "José da Cunha",
    "Unidade":     "Caraguatatuba",
    "Tipo":       "Casa",
    "Para":       "Locação",
    "Status":       "Ativo",
  },
  {
    "COD":       "0021510",
    "Cidade":   "Caraguatatuba",
    "Bairro":     "Indaiá",
    "Proprietário": "José da Cunha",
    "Unidade":     "Caraguatatuba",
    "Tipo":       "Casa",
    "Para":       "Locação",
    "Status":       "Ativo",
  },
  {
    "COD":       "0021510",
    "Cidade":   "Caraguatatuba",
    "Bairro":     "Indaiá",
    "Proprietário": "José da Cunha",
    "Unidade":     "Caraguatatuba",
    "Tipo":       "Casa",
    "Para":       "Locação",
    "Status":       "Ativo",
  },
  {
    "COD":       "0021510",
    "Cidade":   "Caraguatatuba",
    "Bairro":     "Indaiá",
    "Proprietário": "José da Cunha",
    "Unidade":     "Caraguatatuba",
    "Tipo":       "Casa",
    "Para":       "Locação",
    "Status":       "Ativo",
  },
  {
    "COD":       "0021510",
    "Cidade":   "Caraguatatuba",
    "Bairro":     "Indaiá",
    "Proprietário": "José da Cunha",
    "Unidade":     "Caraguatatuba",
    "Tipo":       "Casa",
    "Para":       "Locação",
    "Status":       "Ativo",
  },
];

var propertiesColumnsSelectFilter = [1, 5, 6];

var propertiesColumns = [
  { data: 'COD' },
  { data: 'Cidade' },
  { data: 'Bairro' },
  { data: 'Proprietário' },
  { data: 'Unidade' },
  { data: 'Tipo' },
  { data: 'Para' },
  { 
    data: 'Status',
    render: function (data) {
      return data === 'Ativo' ?
        `<span class="badge badge-green-light">${data}</span>` :
        `<span class="badge badge-red-light">${data}</span>`;
    }
  },
  { data: '' },
];

var propertiesColumnDefs = [
  {
    targets: -1,
    data: null,
    defaultContent: '<a href="/cms/imovel" class="btn btn-main cms-btn"><svg width="20" height="20" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0)"><path d="M1.3335 16C1.3335 16 6.66683 5.33331 16.0002 5.33331C25.3335 5.33331 30.6668 16 30.6668 16C30.6668 16 25.3335 26.6666 16.0002 26.6666C6.66683 26.6666 1.3335 16 1.3335 16Z" stroke="#FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 20C18.2091 20 20 18.2091 20 16C20 13.7909 18.2091 12 16 12C13.7909 12 12 13.7909 12 16C12 18.2091 13.7909 20 16 20Z" stroke="#FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></g><defs><clipPath id="clip0"><rect width="32" height="32" fill="white"/></clipPath></defs></svg></a>'
  },
];

var usersData = [
  {
    "id": 1,
    "Data":       "00/00/0000",
    "Nome":   "Nome do usuário",
    "e-mail":     "usuario@email.com",
    "telefone": "(11) 9999-9999",
  },
  {
    "id": 2,
    "Data":       "00/00/0000",
    "Nome":   "Nome do usuário",
    "e-mail":     "usuario@email.com",
    "telefone": "(11) 9999-9999",
  },
  {
    "id": 3,
    "Data":       "00/00/0000",
    "Nome":   "Nome do usuário",
    "e-mail":     "usuario@email.com",
    "telefone": "(11) 9999-9999",
  },
];

var usersColumns = [
  { data: 'Data' },
  { data: 'Nome' },
  { data: 'e-mail' },
  { data: 'telefone' },
  { data: '' },
];

var usersColumnDefs = [
  {
    targets: -1,    
    render: function ( data, type, row, meta ) {
      return `
        <div class="d-flex gap-2 justify-content-end align-items-center">
          <a class="btn btn-main cms-btn" href="#${row.id}">
            <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.0417 2.12501C12.2278 1.93897 12.4486 1.7914 12.6917 1.69071C12.9348 1.59003 13.1953 1.53821 13.4584 1.53821C13.7215 1.53821 13.982 1.59003 14.2251 1.69071C14.4682 1.7914 14.689 1.93897 14.8751 2.12501C15.0611 2.31105 15.2087 2.53191 15.3094 2.77498C15.4101 3.01805 15.4619 3.27858 15.4619 3.54168C15.4619 3.80478 15.4101 4.0653 15.3094 4.30837C15.2087 4.55144 15.0611 4.7723 14.8751 4.95834L5.31258 14.5208L1.41675 15.5833L2.47925 11.6875L12.0417 2.12501Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
          <a href="#" class="btn btn-main cms-btn" href="#${row.id}">
            <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
        </div>
      `;  
    },
  },
];

var newsletterData = [
  {
    "id": 1,
    "Data":       "00/00/0000",
    "e-mail":     "usuario@email.com",
  },
  {
    "id": 2,
    "Data":       "00/00/0000",
    "e-mail":     "usuario@email.com",
  },
  {
    "id": 3,
    "Data":       "00/00/0000",
    "e-mail":     "usuario@email.com",
  },
  {
    "id": 4,
    "Data":       "00/00/0000",
    "e-mail":     "usuario@email.com",
  },
  {
    "id": 5,
    "Data":       "00/00/0000",
    "e-mail":     "usuario@email.com",
  },
];

var newsletterColumns = [
  { data: 'Data' },
  { data: 'e-mail' },
  { data: '' },
];

var newsletterColumnDefs = [
  {
    targets: -1,    
    render: function ( data, type, row, meta ) {
      // ${row.id}

      return `
        <div class="d-flex gap-2 justify-content-end align-items-center">
          <a class="btn btn-main cms-btn" href="/cms/newsletter/edit">
            <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.0417 2.12501C12.2278 1.93897 12.4486 1.7914 12.6917 1.69071C12.9348 1.59003 13.1953 1.53821 13.4584 1.53821C13.7215 1.53821 13.982 1.59003 14.2251 1.69071C14.4682 1.7914 14.689 1.93897 14.8751 2.12501C15.0611 2.31105 15.2087 2.53191 15.3094 2.77498C15.4101 3.01805 15.4619 3.27858 15.4619 3.54168C15.4619 3.80478 15.4101 4.0653 15.3094 4.30837C15.2087 4.55144 15.0611 4.7723 14.8751 4.95834L5.31258 14.5208L1.41675 15.5833L2.47925 11.6875L12.0417 2.12501Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
          <a href="#" class="btn btn-main cms-btn" href="#${row.id}">
            <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
        </div>
      `;                  
    },
  },
];

var cmsUsersData = [
  {
    "id": 1,
    "Data":       "00/00/0000",
    "Nome":   "Nome do usuário",
    "e-mail":     "usuario@email.com",
    "telefone": "(11) 9999-9999",
  },
  {
    "id": 2,
    "Data":       "00/00/0000",
    "Nome":   "Nome do usuário",
    "e-mail":     "usuario@email.com",
    "telefone": "(11) 9999-9999",
  },
  {
    "id": 3,
    "Data":       "00/00/0000",
    "Nome":   "Nome do usuário",
    "e-mail":     "usuario@email.com",
    "telefone": "(11) 9999-9999",
  },
];

var cmsUsersColumns = [
  { data: 'Data' },
  { data: 'Nome' },
  { data: 'e-mail' },
  { data: '' },
];

var cmsUsersColumnDefs = [
  {
    targets: -1,    
    render: function ( data, type, row, meta ) {
      return `
        <div class="d-flex gap-2 justify-content-end align-items-center">
          <a class="btn btn-main cms-btn" href="/cms/usuarios/edit">
            <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.0417 2.12501C12.2278 1.93897 12.4486 1.7914 12.6917 1.69071C12.9348 1.59003 13.1953 1.53821 13.4584 1.53821C13.7215 1.53821 13.982 1.59003 14.2251 1.69071C14.4682 1.7914 14.689 1.93897 14.8751 2.12501C15.0611 2.31105 15.2087 2.53191 15.3094 2.77498C15.4101 3.01805 15.4619 3.27858 15.4619 3.54168C15.4619 3.80478 15.4101 4.0653 15.3094 4.30837C15.2087 4.55144 15.0611 4.7723 14.8751 4.95834L5.31258 14.5208L1.41675 15.5833L2.47925 11.6875L12.0417 2.12501Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
          <a href="#" class="btn btn-main cms-btn" href="#${row.id}">
            <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
        </div>
      `;  
    },
  },
];

var unitsContactData = [
  {
    "id": 1,
    "unidade":   "Guarulhos",
    "whatsapp": "(11) 9 2222-3333",
  },
  {
    "id": 2,
    "unidade":   "Moema",
    "whatsapp": "(11) 4444-5555",
  },
  {
    "id": 3,
    "unidade":   "Santana",
    "whatsapp": "(11) 6666-7777",
  },
];

var unitsContactColumns = [
  { data: 'unidade' },
  { data: 'whatsapp' },
  { data: '' },
];

var unitsContactColumnDefs = [
  {
    targets: -1,    
    render: function ( data, type, row, meta ) {
      return `
        <div class="d-flex gap-2 justify-content-end align-items-center">
          <a class="btn btn-main cms-btn" href="/cms/agencias/edit">
            <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.0417 2.12501C12.2278 1.93897 12.4486 1.7914 12.6917 1.69071C12.9348 1.59003 13.1953 1.53821 13.4584 1.53821C13.7215 1.53821 13.982 1.59003 14.2251 1.69071C14.4682 1.7914 14.689 1.93897 14.8751 2.12501C15.0611 2.31105 15.2087 2.53191 15.3094 2.77498C15.4101 3.01805 15.4619 3.27858 15.4619 3.54168C15.4619 3.80478 15.4101 4.0653 15.3094 4.30837C15.2087 4.55144 15.0611 4.7723 14.8751 4.95834L5.31258 14.5208L1.41675 15.5833L2.47925 11.6875L12.0417 2.12501Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
          <a href="#" class="btn btn-main cms-btn" href="#${row.id}">
            <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
        </div>
      `;  
    },
  },
];

var testimonialsData = [
  {
    "id": 1,
    "cliente": "Guilherme",
    "paginas": "Home, Anuncie Conosco",
  },
  {
    "id": 2,
    "cliente": "Micaela",
    "paginas": "Home, Anuncie Conosco",
  },
  {
    "id": 3,
    "cliente": "Sandro",
    "paginas": "Home, Anuncie Conosco",
  },
];

var testimonialsColumns = [
  { data: 'cliente' },
  { data: 'paginas' },
  { data: '' },
];

var testimonialsColumnDefs = [
  {
    targets: -1,    
    render: function ( data, type, row, meta ) {
      return `
        <div class="d-flex gap-2 justify-content-end align-items-center">
          <a class="btn btn-main cms-btn" href="/cms/depoimentos/edit">
            <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.0417 2.12501C12.2278 1.93897 12.4486 1.7914 12.6917 1.69071C12.9348 1.59003 13.1953 1.53821 13.4584 1.53821C13.7215 1.53821 13.982 1.59003 14.2251 1.69071C14.4682 1.7914 14.689 1.93897 14.8751 2.12501C15.0611 2.31105 15.2087 2.53191 15.3094 2.77498C15.4101 3.01805 15.4619 3.27858 15.4619 3.54168C15.4619 3.80478 15.4101 4.0653 15.3094 4.30837C15.2087 4.55144 15.0611 4.7723 14.8751 4.95834L5.31258 14.5208L1.41675 15.5833L2.47925 11.6875L12.0417 2.12501Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
          <a href="#" class="btn btn-main cms-btn" href="#${row.id}">
            <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
        </div>
      `;  
    },
  },
];

var language = {
  "decimal":        "",
  "emptyTable":     "Não há dados na tabela",
  "info":           " de _TOTAL_",
  "infoEmpty":      "0 de 0",
  "infoFiltered":   "(filtrado de _MAX_ items)",
  "infoPostFix":    "",
  "thousands":      ",",
  "lengthMenu":     "_MENU_",
  "loadingRecords": "Carregando...",
  "processing":     "Processando...",
  "search":         "",
  "searchPlaceholder": "Faça uma busca...",
  "zeroRecords":    "Nenhum item foi encontrado",
  "paginate": {
      "first":      "",
      "last":       "",
      "next":       " ",
      "previous":   " "
  },
  "aria": {
    "sortAscending":  ": ordernar coluna em ordem crescente",
    "sortDescending": ": ordernar coluna em ordem descrescente"
  }
};

const insertSearchBtn = () => {
  var searchBtn = '<button class="search-btn" type="search"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></button>';
  
  $('.cms-table-top .search-input-group').find('.input-group-text').html(searchBtn);
}

const insertExportBtn = () => {
  let exportBtn = '<a class="btn bg-main-dark rounded-pill du-main-btn text-white" href="#">Download</a>';
  
  $('.cms-table-top').find('.table-export').html(exportBtn);
}

const itemsPerPageSelectpicker = () => {
  var dataTablesLength = $('.dataTables_length select');
  dataTablesLength.removeClass('form-select');
  dataTablesLength.addClass('light-select-style');
  dataTablesLength.selectpicker();
}

$(document).ready(function() {
  let cmsPropertiesRoute = $('#cms-properties-table').data('route');
  console.log(cmsPropertiesRoute)

  // $('#cms-properties-table').DataTable({
  //   processing: true,
  //   serverSide: true,
  //   ajax: cmsPropertiesRoute,
  //   // data: propertiesData,
  //   columns: propertiesColumns,
  //   columnDefs: propertiesColumnDefs,
  //   dom: '<"cms-table-top d-flex justify-content-between align-items-center" <"table-filters"><"search-input-group input-group justify-content-end"f<"input-group-text">>>rt<"cms-table-bottom d-flex align-items-end justify-content-between" <"d-flex align-items-center"li>p><"clear">',
  //   language,
  //   fixedHeader: {
  //     header: true,
  //     footer: false
  //   },
  //   initComplete: function () {
  //     insertSearchBtn();
  //     itemsPerPageSelectpicker();
  //     console.log($(this))

  //     this.api().columns().every( function () {
  //       var column = this;

  //       if (propertiesColumnsSelectFilter.includes(column.selector.cols)) {
  //         var select = $('<select class="selectpicker light-select-style w-75"><option value="" selected>Selecione</option></select>').appendTo( $(".table-filters") )
  //                 .on( 'change', function () {
  //                   var val = $.fn.dataTable.util.escapeRegex(
  //                     $(this).val()
  //                   );

  //                   column.search( val ? '^'+val+'$' : '', true, false ).draw();
  //                 });

  //         column.data().unique().sort().each( function ( d, j ) {
  //           select.append( '<option value="'+d+'">'+d+'</option>' )
  //         });
  //       }
        
  //     });
  //   }
  // });

  $('#cms-pages-table').DataTable({
    dom: 'rt<"cms-table-bottom d-flex align-items-end justify-content-between" <"d-flex align-items-center"li>p><"clear">',
    language,
  });

  // $('#cms-site-users-table').DataTable({
  //   data: usersData,
  //   columns: usersColumns,
  //   columnDefs: usersColumnDefs,
  //   dom: '<"cms-table-top d-flex gap-3 justify-content-end align-items-center" <"table-export"><"search-input-group input-group justify-content-end search-width-lg"f<"input-group-text">>>rt<"cms-table-bottom d-flex align-items-end justify-content-between" <"d-flex align-items-center"li>p><"clear">',
  //   buttons: [
  //     'copy', 'csv', 'excel', 'pdf', 'print'
  //   ],
  //   language,
  //   fixedHeader: {
  //     header: true,
  //     footer: false
  //   },
  //   initComplete: function () {
  //     insertSearchBtn();
  //     itemsPerPageSelectpicker();
  //     insertExportBtn();
  //   }
  // });

  // $('#cms-newsletter-table').DataTable({
  //   data: newsletterData,
  //   columns: newsletterColumns,
  //   columnDefs: newsletterColumnDefs,
  //   dom: '<"cms-table-top d-flex gap-3 justify-content-end align-items-center" <"table-export"><"search-input-group input-group justify-content-end search-width-lg"f<"input-group-text">>>rt<"cms-table-bottom d-flex align-items-end justify-content-between" <"d-flex align-items-center"li>p><"clear">',
  //   buttons: [
  //     'copy', 'csv', 'excel', 'pdf', 'print'
  //   ],
  //   language,
  //   fixedHeader: {
  //     header: true,
  //     footer: false
  //   },
  //   initComplete: function () {
  //     insertSearchBtn();
  //     itemsPerPageSelectpicker();
  //     insertExportBtn();
  //   }
  // });
  
  $('#cms-users-table').DataTable({
    data: cmsUsersData,
    columns: cmsUsersColumns,
    columnDefs: cmsUsersColumnDefs,
    dom: '<"cms-table-top d-flex gap-3 justify-content-end align-items-center" <"table-export"><"search-input-group input-group justify-content-end search-width-lg"f<"input-group-text">>>rt<"cms-table-bottom d-flex align-items-end justify-content-between" <"d-flex align-items-center"li>p><"clear">',
    buttons: [
      'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    language,
    fixedHeader: {
      header: true,
      footer: false
    },
    initComplete: function () {
      insertSearchBtn();
      itemsPerPageSelectpicker();
    }
  });

  $('#units-contact-table').DataTable({
    data: unitsContactData,
    columns: unitsContactColumns,
    columnDefs: unitsContactColumnDefs,
    dom: 'rt<"cms-table-bottom d-flex align-items-end justify-content-between" <"d-flex align-items-center"li>p><"clear">',
    buttons: [
      'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    language,
    fixedHeader: {
      header: true,
      footer: false
    },
    initComplete: function () {
      itemsPerPageSelectpicker();
    }
  });

  // $('#testimonials-table').DataTable({
  //   data: testimonialsData,
  //   columns: testimonialsColumns,
  //   columnDefs: testimonialsColumnDefs,
  //   dom: 'rt<"cms-table-bottom d-flex align-items-end justify-content-between" <"d-flex align-items-center"li>p><"clear">',
  //   buttons: [
  //     'copy', 'csv', 'excel', 'pdf', 'print'
  //   ],
  //   language,
  //   fixedHeader: {
  //     header: true,
  //     footer: false
  //   },
  //   initComplete: function () {
  //     itemsPerPageSelectpicker();
  //   }
  // });

  let toggleFormContentBtns = document.getElementsByClassName("toggleFormContentBtn");

  Array.from(toggleFormContentBtns).forEach(function(element) {
    element.addEventListener('click', handlerFormContentBtn);
  });
});

