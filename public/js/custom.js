function getParentByTagName(obj, tagName) {
    tagName = tagName.toLowerCase();
    while (obj!= null && obj.tagName!=null && obj.tagName.toLowerCase() !==
    tagName) {
        obj=obj.parentNode;
    }
    return obj;
}

setInterval(function(){
    var list = document.getElementsByClassName("dg-color");

    for (var i = 0; i < list.length; i++) {
        list[i].parentElement.parentElement.parentElement.parentElement.classList.add('bg-green');
    }
}, 1000);

setInterval(function(){
    var list = document.getElementsByClassName("red-color");

    for (var i = 0; i < list.length; i++) {
        list[i].parentElement.parentElement.parentElement.parentElement.classList.add('bg-red');
    }
}, 1000);



