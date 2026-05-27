        
        <footer style="text-align: center; height: 87px; background: linear-gradient(0.25turn, #3f87a6, #ebf8e1, #f69d3c)">
            <div class="container-fluid p-3 pt-3">
                <p>ПТПСМ<br>2026</p>
            </div>
        </footer>
    </main>
    <script src="/assets/bootstrap/js/bootstrap.bundle.js"></script>

      <script>
            // Example starter JavaScript for disabling form submissions if there are invalid fields
      (() => {
        'use strict'

        // Fetch all the forms we want to apply custom Bootstrap validation styles to
        const forms = document.querySelectorAll('.needs-validation')

        // Loop over them and prevent submission
        Array.from(forms).forEach(form => {
          form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
              event.preventDefault()
              event.stopPropagation()
            }

            form.classList.add('was-validated')
          }, false)
        })
      })()
      </script>
</body>
</html>