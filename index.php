<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ระบบจัดการสินค้า</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <h1>ระบบจัดการสินค้า</h1>

    <div class="form-section">
        <input type="text" id="name" placeholder="ชื่อสินค้า">
        <input type="number" id="price" placeholder="ราคา (บาท)">
        <button class="add" onclick="addProduct()">เพิ่มสินค้า</button>
    </div>

    <table>
        <thead>
            <tr>
                <th>ชื่อสินค้า</th>
                <th>ราคา (บาท)</th>
                <th>วันที่เพิ่ม</th>
                <th>จัดการ</th>
            </tr>
        </thead>
        <tbody id="tableData"></tbody>
    </table>
</div>

<script>

const api = "api/products.php";

function loadProducts(){
    fetch(api)
    .then(res=>res.json())
    .then(data=>{
        let output="";
        data.forEach(p=>{
            output+=`
            <tr>
                <td>${p.product_name}</td>
                <td>${Number(p.price).toLocaleString()} บาท</td>
                <td>${p.created_at}</td>
                <td>
                    <button class="edit" onclick="editProduct(${p.id}, '${p.product_name}', ${p.price})">แก้ไข</button>
                    <button class="delete" onclick="deleteProduct(${p.id})">ลบ</button>
                </td>
            </tr>`;
        });
        document.getElementById("tableData").innerHTML=output;
    });
}

function addProduct(){
    const name = document.getElementById("name").value;
    const price = document.getElementById("price").value;

    if(name==="" || price===""){
        alert("กรุณากรอกข้อมูลให้ครบ");
        return;
    }

    fetch(api,{
        method:"POST",
        headers:{"Content-Type":"application/json"},
        body:JSON.stringify({
            product_name:name,
            price:parseFloat(price)
        })
    })
    .then(res=>res.json())
    .then(()=>{
        loadProducts();
        document.getElementById("name").value="";
        document.getElementById("price").value="";
    });
}

function editProduct(id,name,price){
    const newName = prompt("แก้ไขชื่อสินค้า:",name);
    const newPrice = prompt("แก้ไขราคา:",price);

    if(newName===null || newPrice===null) return;

    fetch(api,{
        method:"PUT",
        headers:{"Content-Type":"application/json"},
        body:JSON.stringify({
            id:id,
            product_name:newName,
            price:parseFloat(newPrice)
        })
    })
    .then(res=>res.json())
    .then(()=>loadProducts());
}

function deleteProduct(id){
    if(confirm("ต้องการลบสินค้านี้หรือไม่?")){
        fetch(api,{
            method:"DELETE",
            headers:{"Content-Type":"application/json"},
            body:JSON.stringify({id:id})
        })
        .then(res=>res.json())
        .then(()=>loadProducts());
    }
}

loadProducts();

</script>

</body>
</html>
