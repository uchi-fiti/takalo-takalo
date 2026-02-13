window.addEventListener("load", () => {
    const form = document.querySelector("#loginForm");
    async function callValidate() {
        const formData = new FormData(form);
        const response = await fetch("/login", {
            method: "POST",
            body: formData,
            headers: { "X-Requested-With": "XMLHttpRequest" }
        });
        return response.json();
    }
    form.addEventListener("submit", async (e) => {
        e.preventDefault();
        const response = await callValidate();
        if(response.ok && response.id) {
            window.location.href = "/startUserSession/"+response.id;
            console.log("session starting for user " + response.id);
        } else {
            console.log("Not ok");
        }
    });
});