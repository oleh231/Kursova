const contentTabs=document.querySelectorAll('.tab-content');// зберігаємо всі вказівники на indext.html
const princsOfWorkUrl=`http://localhost/kursova/kurs-lab8/kurs-lab8/api/PrincsOfWork`;//адреси до ейнтпойнтів в апі
const princsOfWorkTableBody=document.querySelector('#princofworkTable tbody');//зберігає селектор для таблиці
const princsOfWorkForm=document.getElementById('princofworkForm');//зберігає форму
const spheresOfServiceUrl=`http://localhost/kursova/kurs-lab8/kurs-lab8/api/SpheresOfService`;
const spheresOfServiceTableBody=document.querySelector('#sphereofserviceTable tbody');
const spheresOfServiceForm=document.getElementById('sphereofserviceForm');
const propertiesUrl=`http://localhost/kursova/kurs-lab8/kurs-lab8/api/Properties`;
const propertiesTableBody=document.querySelector('#propertyTable tbody');
const propertiesForm=document.getElementById('propertyForm');
const airDryersUrl=`http://localhost/kursova/kurs-lab8/kurs-lab8/api/AirDryers`;
const airDryersTableBody=document.querySelector('#airDryerTable tbody');
const airDryersForm=document.getElementById('airDryerForm');
const loginForm=document.getElementById('loginForm');
const princOfWorkDropdown=document.querySelector('#airDryerForm select[name="princofworkid"]');//додавання дропдауна
const sphereOfServiceDropdown=document.querySelector('#airDryerForm select[name="sphereofserviceid"]'); //додавання дропдауна
const profileUrl=`http://localhost/kursova/kurs-lab8/kurs-lab8/api/Profile`;
const searchForm=document.getElementById('searchForm');
function getLoginInfo(){
    fetch(profileUrl)
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if(!data.login){
            document.getElementById('loginContainer').style.display='block';
            document.getElementById('contentContainer').style.display='none';
        } else{
            document.getElementById('loginContainer').style.display='none';
            document.getElementById('contentContainer').style.display='block';
            displayPrincsOfWork();
            displaySpheresOfService();
            displayProperties();
            displayAirDryers('');
        }
    })
    .catch(error => {
        console.error('There was a problem with the fetch operation:', error);
    });
}
function showContentTab(target){
    for(let i=0;i<contentTabs.length;i++){
        contentTabs[i].style.display='none';
    }
    document.querySelector(target).style.display='block';
}
showContentTab('#princofworkContent');
function displayPrincsOfWork(){
    fetch(princsOfWorkUrl)
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        let princsOfWork=data.princsOfWork;
        let content=``;
        let dropDownOptions=``;//коли додаємо нову опцію в принципах роботи, щоб одразу появилися на сторінці осушувачів повітря
        for (let i=0;i<princsOfWork.length;i++){
            dropDownOptions+=`<option value="${princsOfWork[i].id}">${princsOfWork[i].name}</option>`;
            content+=`<tr>
                    <td>${princsOfWork[i].id}</td>
                    <td>${princsOfWork[i].name}</td>
                    <td>
                        <a class="btn btn-warning edit-princofwork-btn" data-id="${princsOfWork[i].id}" href="#">Редагувати</a>
                        <a class="btn btn-danger delete-princofwork-btn" data-id="${princsOfWork[i].id}" href="#">Видалити</a>
                    </td>
                </tr>`;
        }
        princOfWorkDropdown.innerHTML=dropDownOptions;
        princsOfWorkTableBody.innerHTML=content;
    })
    .catch(error => {
        console.error('There was a problem with the fetch operation:', error);
    });
}
function displaySpheresOfService(){
    fetch(spheresOfServiceUrl)
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        let spheresOfService=data.spheresOfService;
        let content=``;
        let dropDownOptions=``;
        for (let i=0;i<spheresOfService.length;i++){
            dropDownOptions+=`<option value="${spheresOfService[i].id}">${spheresOfService[i].name}</option>`;
            content+=`<tr>
                    <td>${spheresOfService[i].id}</td>
                    <td>${spheresOfService[i].name}</td>
                    <td>
                        <a class="btn btn-warning edit-sphereofservice-btn" data-id="${spheresOfService[i].id}" href="#">Редагувати</a>
                        <a class="btn btn-danger delete-sphereofservice-btn" data-id="${spheresOfService[i].id}" href="#">Видалити</a>
                    </td>
                </tr>`;
        }
        sphereOfServiceDropdown.innerHTML=dropDownOptions;
        spheresOfServiceTableBody.innerHTML=content;
    })
    .catch(error => {
        console.error('There was a problem with the fetch operation:', error);
    });
}
function displayProperties(){
    fetch(propertiesUrl)
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        let properties=data.properties;
        let content=``;
        let inputsContent=``;
        for (let i=0;i<properties.length;i++){
            content+=`<tr>
                    <td>${properties[i].id}</td>
                    <td>${properties[i].name}</td>
                    <td>${properties[i].units}</td>
                    <td>
                        <a class="btn btn-warning edit-property-btn" data-id="${properties[i].id}" href="#">Редагувати</a>
                        <a class="btn btn-danger delete-property-btn" data-id="${properties[i].id}" href="#">Видалити</a>
                    </td>
                </tr>`;
                inputsContent+=`<p>
            <input type="text" class="form-control prop-input" required placeholder="${properties[i].name} ${properties[i].units}" name="prop_${properties[i].id}"/>
            </p>` //заносимо пропертіс як поля вводу, щоб вони відображалися на сторінці аірдруерс
        }
        propertiesTableBody.innerHTML=content;
        document.getElementById('propertiesInputContainer').innerHTML=inputsContent;
    })
    .catch(error => {
        console.error('There was a problem with the fetch operation:', error);
    });
}
function displayAirDryers(search){
    let url=airDryersUrl;
    if(search!=''){
        url+='?search='+search;
    }
    fetch(url)
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        let airDryers=data.airDryers;
        let content=``;
        for (let i=0;i<airDryers.length;i++){
            let propertiesContent=``;
            for (j=0;j<airDryers[i].properties.length;j++){
                propertiesContent+=`
                ${airDryers[i].properties[j].name}: ${airDryers[i].properties[j].value} ${airDryers[i].properties[j].units} </br>
                `
            }
            content+=`<tr>
                    <td>${airDryers[i].id}</td>
                    <td>${airDryers[i].vendor}</td>
                    <td>${airDryers[i].model}</td>
                    <td>${airDryers[i].princofworkname}</td>
                    <td>${airDryers[i].sphereofservicename}</td>
                    <td>${airDryers[i].price}</td>
                    <td>${propertiesContent}</td>
                    <td>
                        <a class="btn btn-warning edit-airDryer-btn" data-id="${airDryers[i].id}" href="#">Редагувати</a>
                        <a class="btn btn-danger delete-airDryer-btn" data-id="${airDryers[i].id}" href="#">Видалити</a>
                    </td>
                </tr>`;
        }
        airDryersTableBody.innerHTML=content;
    })
    .catch(error => {
        console.error('There was a problem with the fetch operation:', error);
    });
}
searchForm.addEventListener("submit", function(event) {
        event.preventDefault(); 
        displayAirDryers(document.querySelector('#searchForm input[name="search"]').value);
        searchForm.reset();
    });
 princsOfWorkForm.addEventListener("submit", function(event) {
        event.preventDefault(); 
        const dataToSend = {
            name: document.querySelector('#princofworkForm input[name="name"]').value,
            id:document.querySelector('#princofworkForm input[name="id"]').value
        };
        let options={}
        if(dataToSend['id']){
            options = {
                method: 'UPDATE',
                headers: {
                'Content-Type': 'application/json'
                },
                body: JSON.stringify(dataToSend)
            };
        } else{
            options = {
                method: 'POST',
                headers: {
                'Content-Type': 'application/json'
                },
                body: JSON.stringify(dataToSend)
            };
        }
        
        fetch(princsOfWorkUrl, options)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            princsOfWorkForm.reset();
            document.querySelector('#princofworkForm input[name="id"]').value='';
            displayPrincsOfWork();
        });

    });
    loginForm.addEventListener("submit", function(event) {
        event.preventDefault(); 
        const dataToSend = {
            login: document.querySelector('#loginForm input[name="login"]').value,
            password:document.querySelector('#loginForm input[name="password"]').value
        };
        let options = {
                method: 'POST',
                headers: {
                'Content-Type': 'application/json'
                },
                body: JSON.stringify(dataToSend)
            };
        fetch(profileUrl, options)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
            })
            .then(data => {
                if(!data.login){
                    document.getElementById('loginContainer').style.display='block';
                    document.getElementById('contentContainer').style.display='none';
                    document.getElementById('loginError').innerHTML='Неправильний логін або пароль';
                } else{
                    document.getElementById('loginContainer').style.display='none';
                    document.getElementById('contentContainer').style.display='block';
                    document.getElementById('loginError').innerHTML='';
                    displayPrincsOfWork();
                    displaySpheresOfService();
                    displayProperties();
                    displayAirDryers('');
                }
            })
            .catch(error => {
                console.error('There was a problem with the fetch operation:', error);
            });
    });
    spheresOfServiceForm.addEventListener("submit", function(event) {
        event.preventDefault(); 
        const dataToSend = {
            name: document.querySelector('#sphereofserviceForm input[name="name"]').value,
            id:document.querySelector('#sphereofserviceForm input[name="id"]').value
        };
        let options={}
        if(dataToSend['id']){
            options = {
                method: 'UPDATE',
                headers: {
                'Content-Type': 'application/json'
                },
                body: JSON.stringify(dataToSend)
            };
        } else{
            options = {
                method: 'POST',
                headers: {
                'Content-Type': 'application/json'
                },
                body: JSON.stringify(dataToSend)
            };
        }
        
        fetch(spheresOfServiceUrl, options)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            spheresOfServiceForm.reset();
            document.querySelector('#sphereofserviceForm input[name="id"]').value='';
            displaySpheresOfService();
        });

    });
     propertiesForm.addEventListener("submit", function(event) {
        event.preventDefault(); 
        const dataToSend = {
            units: document.querySelector('#propertyForm input[name="units"]').value,
            name: document.querySelector('#propertyForm input[name="name"]').value,
            id:document.querySelector('#propertyForm input[name="id"]').value
        };
        let options={}
        if(dataToSend['id']){
            options = {
                method: 'UPDATE',
                headers: {
                'Content-Type': 'application/json'
                },
                body: JSON.stringify(dataToSend)
            };
        } else{
            options = {
                method: 'POST',
                headers: {
                'Content-Type': 'application/json'
                },
                body: JSON.stringify(dataToSend)
            };
        }
        
        fetch(propertiesUrl, options)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            propertiesForm.reset();
            document.querySelector('#propertyForm input[name="id"]').value='';
            displayProperties();
        });

    });
    airDryersForm.addEventListener("submit", function(event) {
        event.preventDefault();
        let propInputs=document.querySelectorAll('.prop-input');
        let inputValuesArray=[];
        for(let i=0;i<propInputs.length;i++){
            inputValuesArray[propInputs[i].getAttribute('name')]=propInputs[i].value;
        }
        const dataToSend = {
            vendor: document.querySelector('#airDryerForm input[name="vendor"]').value,
            model: document.querySelector('#airDryerForm input[name="model"]').value,
            price:document.querySelector('#airDryerForm input[name="price"]').value,
            princofworkid: document.querySelector('#airDryerForm select[name="princofworkid"]').value,
            sphereofserviceid: document.querySelector('#airDryerForm select[name="sphereofserviceid"]').value,
            id:document.querySelector('#airDryerForm input[name="id"]').value,...inputValuesArray
        };
        let options={}
        if(dataToSend['id']){
            options = {
                method: 'UPDATE',
                headers: {
                'Content-Type': 'application/json'
                },
                body: JSON.stringify(dataToSend)
            };
        } else{
            options = {
                method: 'POST',
                headers: {
                'Content-Type': 'application/json'
                },
                body: JSON.stringify(dataToSend)
            };
        }
        
        fetch(airDryersUrl, options)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            airDryersForm.reset();
            document.querySelector('#airDryerForm input[name="id"]').value='';
            displayAirDryers('');
        });

    });
document.addEventListener('click', function(event) {
  if (event.target.classList.contains('delete-princofwork-btn')) {
    event.preventDefault();
    let id=event.target.getAttribute('data-id');
    const options = {
            method: 'DELETE'
        };
    fetch(princsOfWorkUrl+`?id=`+id, options)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            displayPrincsOfWork();
        });    
  } else if (event.target.classList.contains('edit-princofwork-btn')) {
    event.preventDefault();
    let id=event.target.getAttribute('data-id');
    fetch(princsOfWorkUrl+`?id=`+id)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
    })
    .then(data => {
        let princofwork=data;
            document.querySelector('#princofworkForm input[name="name"]').value=princofwork.name,
            document.querySelector('#princofworkForm input[name="id"]').value=princofwork.id
        });    
  } else if (event.target.classList.contains('delete-sphereofservice-btn')) {
    event.preventDefault();
    let id=event.target.getAttribute('data-id');
    const options = {
            method: 'DELETE'
        };
    fetch(spheresOfServiceUrl+`?id=`+id, options)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            displaySpheresOfService();
        });    
  } else if (event.target.classList.contains('edit-sphereofservice-btn')) {
    event.preventDefault();
    let id=event.target.getAttribute('data-id');
    fetch(spheresOfServiceUrl+`?id=`+id)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
    })
    .then(data => {
        let sphereofservice=data;
            document.querySelector('#sphereofserviceForm input[name="name"]').value=sphereofservice.name,
            document.querySelector('#sphereofserviceForm input[name="id"]').value=sphereofservice.id
        });    
  } else if (event.target.classList.contains('delete-property-btn')) {
    event.preventDefault();
    let id=event.target.getAttribute('data-id');
    const options = {
            method: 'DELETE'
        };
    fetch(propertiesUrl+`?id=`+id, options)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            displayProperties();
        });    
  } else if (event.target.classList.contains('edit-property-btn')) {
    event.preventDefault();
    let id=event.target.getAttribute('data-id');
    fetch(propertiesUrl+`?id=`+id)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
    })
    .then(data => {
        let property=data;
            document.querySelector('#propertyForm input[name="units"]').value=property.units,
            document.querySelector('#propertyForm input[name="name"]').value=property.name,
            document.querySelector('#propertyForm input[name="id"]').value=property.id
        });    
  } else if (event.target.classList.contains('delete-airDryer-btn')) {
    event.preventDefault();
    let id=event.target.getAttribute('data-id');
    const options = {
            method: 'DELETE'
        };
    fetch(airDryersUrl+`?id=`+id, options)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            displayAirDryers('');
        });    
  } else if (event.target.classList.contains('edit-airDryer-btn')) {
    event.preventDefault();
    let id=event.target.getAttribute('data-id');
    fetch(airDryersUrl+`?id=`+id)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
    })
    .then(data => {
        let airDryer=data;
            document.querySelector('#airDryerForm input[name="model"]').value=airDryer.model,
            document.querySelector('#airDryerForm input[name="vendor"]').value=airDryer.vendor,
            document.querySelector('#airDryerForm select[name="princofworkid"]').value=airDryer.princOfWorkid,
            document.querySelector('#airDryerForm select[name="sphereofserviceid"]').value=airDryer.sphereOfServiceid,
            document.querySelector('#airDryerForm input[name="price"]').value=airDryer.price,
            document.querySelector('#airDryerForm input[name="id"]').value=airDryer.id;
            for (let i=0;i<airDryer.properties.length;i++){
                document.querySelector('#airDryerForm input[name="prop_'+airDryer.properties[i].propertyid+'"]').value=airDryer.properties[i].value;
            }
        });    
  }
   else if (event.target.classList.contains('nav-btn')) {
    event.preventDefault();
    if(event.target.id=='logoutBtn'){
        fetch(profileUrl+'?action=logout')
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            getLoginInfo();
        })
        .catch(error => {
            console.error('There was a problem with the fetch operation:', error);
        });
    } else{
        showContentTab(event.target.getAttribute('data-target'));
    }
  }
});    
getLoginInfo();