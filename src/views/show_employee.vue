<template>
  <div class="container my-5">
    <h1 class="text-center mb-4">Employee List</h1>
    <div class="row">
      <div
        class="col-md-3"
        v-for="employee in employees"
        :key="employee.emp_id"
      >
        <div class="card shadow-sm mb-4">
          <img
            v-if="employee.image"
            :src="
              'http://localhost/final_68704080/php_api/uploads/' +
              employee.image
            "
            width="80%"
            height="250"
            class="card-img-top"
            :alt="employee.first_name"
          />
          <div class="card-body text-center">
            <h5 class="card-title">{{ employee.first_name }}</h5>
            <p class="card-text text-primary">Phone : {{ employee.phone }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from "vue";

export default {
  name: "EmployeeList",
  setup() {
    const employees = ref([]);
    const loading = ref(true);
    const error = ref(null);

    // ฟังก์ชันดึงข้อมูลจาก API ด้วย GET
    const fetchemployee = async () => {
      try {
        const response = await fetch(
          "http://localhost/final_68704080/php_api/show_employee.php",
          {
            method: "GET",
            headers: {
              "Content-Type": "application/json",
            },
          }
        );

        if (!response.ok) {
          throw new Error("ไม่สามารถดึงข้อมูลได้");
        }

        const result = await response.json();
        if (result.success) {
          employees.value = result.data;
        } else {
          error.value = result.message;
        }
      } catch (err) {
        error.value = err.message;
      } finally {
        loading.value = false;
      }
    };

    onMounted(() => {
      fetchemployee();
    });

    return {
      employees,
      loading,
      error,
    };
  },
};
</script>
