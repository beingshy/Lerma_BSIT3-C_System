using System;
using System.Collections.Generic;
using System.Net.Http;
using System.Windows.Forms;
using Newtonsoft.Json;

namespace Invoice_System
{
    public partial class Form1 : Form
    {
        public Form1()
        {
            InitializeComponent();
        }

        // =======================
        // MODEL
        // =======================
        public class Patient
        {
            public int id { get; set; }
            public string name { get; set; }
            public int age { get; set; }
            public string condition { get; set; }
        }

        public class ApiResponse
        {
            public string status { get; set; }
            public List<Patient> data { get; set; }
        }

        // =======================
        // GLOBAL VARIABLES
        // =======================
        int selectedPatientId = 0;
        string selectedPatientName = "";
        double total = 0;

        HttpClient client = new HttpClient(); // FIXED (global)

        // =======================
        // LOAD PATIENTS (ONLY ONE FUNCTION)
        // =======================
        private async void btnLoadPatients_Click(object sender, EventArgs e)
        {
            try
            {
                string json = await client.GetStringAsync(
                    "http://localhost/Hospital_System/api/get_patients.php"
                );

                var result = JsonConvert.DeserializeObject<ApiResponse>(json);

                if (result != null && result.data != null)
                {
                    dataGridView1.AutoGenerateColumns = true;
                    dataGridView1.DataSource = null;
                    dataGridView1.DataSource = result.data;
                }
                else
                {
                    MessageBox.Show("No data received from API");
                }
            }
            catch (Exception ex)
            {
                MessageBox.Show("Load Error: " + ex.Message);
            }
        }

        // =======================
        // SELECT PATIENT
        // =======================
        private void dataGridView1_CellClick(object sender, DataGridViewCellEventArgs e)
        {
            if (e.RowIndex >= 0)
            {
                selectedPatientId = Convert.ToInt32(dataGridView1.Rows[e.RowIndex].Cells["id"].Value);
                selectedPatientName = dataGridView1.Rows[e.RowIndex].Cells["name"].Value.ToString();

                if (lblPatient != null)
                {
                    lblPatient.Text = "Patient: " + selectedPatientName + " (ID: " + selectedPatientId + ")";
                }
            }
        }

        // =======================
        // ADD BILL
        // =======================
        private void btnAddBill_Click(object sender, EventArgs e)
        {
            if (selectedPatientId == 0)
            {
                MessageBox.Show("Select patient first!");
                return;
            }

            if (string.IsNullOrWhiteSpace(txtService.Text))
            {
                MessageBox.Show("Enter service");
                return;
            }

            if (!double.TryParse(txtAmount.Text, out double amount))
            {
                MessageBox.Show("Invalid amount");
                return;
            }

            dataGridViewBills.Rows.Add(txtService.Text, amount);

            total += amount;
            lblTotal.Text = "Total: " + total.ToString("0.00");

            txtService.Clear();
            txtAmount.Clear();
        }

        private void Form1_Load(object sender, EventArgs e)
        {

        }
    }
}