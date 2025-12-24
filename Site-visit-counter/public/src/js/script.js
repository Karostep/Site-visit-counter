const draw = (data) => {
    document.querySelector(".counter").innerHTML = `You visited this site ${data["count"]} times!`
}
const insert = async () => {
    const res = await fetch("../server/app/broker.php", {
        method: "POST",
        headers: {"content-type": "application/json"},
        body: JSON.stringify("insite")
    });    
    const data = await res.json();
    draw(data);    
    console.log(data);
}
insert();