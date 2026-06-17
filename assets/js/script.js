function searchEmp(){
let input=document.getElementById("search").value.toLowerCase();
let rows=document.querySelectorAll("#empTable tr");
rows.forEach((r,i)=>{
if(i>0){
r.style.display=r.innerText.toLowerCase().includes(input)?"":"none";
}
});
}
