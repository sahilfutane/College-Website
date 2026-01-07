<?php
function updateCourses() {
      const dept = departmentSelect.value;
      const currentCourse = "<?= htmlspecialchars($course ?? '') ?>";
      courseSelect.innerHTML = '<option value="">-- Select Course --</option>';
      if (courses[dept]) {
        courses[dept].forEach(function(course) {
          const opt = document.createElement('option');
          opt.value = course;
          opt.textContent = course;
          if (course === currentCourse) {
          opt.selected = true;
          }
          courseSelect.appendChild(opt);
        });
      }
    }
    departmentSelect.addEventListener('change', updateCourses);
    updateCourses();
  </script>
</body>
</html>