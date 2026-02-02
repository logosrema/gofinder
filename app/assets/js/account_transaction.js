$(function () {

  function showToast(title, message, type) {
    $.toast({
      position: "bottom-right",
      title: title,
      message: message,
      type: type,
      duration: 3000
    });
  }

  
  function formatMoney(money) {
    let moneyStr = String(money);
    if (moneyStr.includes(".")) {
      let parts = moneyStr.split(".");
      if (parts[1].length > 2) {
        parts[1] = parts[1].substring(0, 4);
      }
      moneyStr = parts.join(".").replace(/\.?0+$/, "");
    }
    return moneyStr;
  }

    const AccountTransactions = (data) => {
    let html = "";

    const statusColor = {
      1: { title: "Deposit", color: "#4CAF50" },
      4: { title: "Withdrawal", color: "#F44336" },
    
      
    };
    //  console.log(data)
    account_change
: 
"59.1"
balance
: 
"60.14460688"
dateTime
: 
"2025-10-29 16:27:34"
date_created
: 
"2025-10-29 16:29:00"
game_type
: 
1
order_id
: 
"3B3547B08220251029"
order_type
: 
3
trans_id
: 
897

   data.forEach(item => {
    //  let username =
       
      // let timezone = item.timezone.split(" ");
      // timezone = `${timezone[0]}<span style="margin-left: 1rem;">GMT${timezone[1]}</span>`;
      html += `
                    <tr>
                        <td>steve</td>
                        <td>${item.order_type}</td>
                        <td>${item.account_change}</td>
                        <td>bank card</td>
                        <td>${item.date_created}</td>
                        <td>${item.order_id}</td>
                        <td>pending</td>
                       
                    </tr>
                `;
    });
    return html;
  };

 const render = (data) => {
    var html = AccountTransactions(data);
    $("#tranasContainer").html(html);
  };

  let currentPage = 1;
  let pageLimit = 20;

  async function fetchTrasaction(page, pageLimit) {
  try {
    const response = await fetch(`../account/transactiondata/${page}/${pageLimit}`);
    const data = await response.json();
     render(data.transaction);
      renderPagination(data.totalPages, currentPage, (currentPage) => fetchTrasaction(currentPage, pageLimit)); // Pass callback
     document.getElementById("paging_info").innerHTML = `${"Page"} ${currentPage} ${"Of"} ${data.totalPages} ${"Page"}`;

  } catch (error) {
    console.error("Error fetching data:", error);
  }
}

// Call the function
fetchTrasaction(currentPage, pageLimit);

  function renderPagination(totalPages, currentPage, callback) {
      let pagLink = `<ul class='pagination justify-content-end'>`;
      // Previous Button
      pagLink += `
    <li class='page-item ${currentPage === 1 ? "disabled" : ""}'>
      <a class='page-link' href='#' data-page='${currentPage - 1}'>
        <i class='bx bx-chevron-left'></i>
      </a>
    </li>`;
      // Page numbers with ellipsis
      for (let i = 1; i <= totalPages; i++) {
          if (i === currentPage) {
              pagLink += `<li class='page-item active'><a class='page-link' href='#'>${i}</a></li>`;
          } else if (i === 1 || i === totalPages || Math.abs(i - currentPage) <= 2) {
              pagLink += `<li class='page-item'><a class='page-link' href='#' data-page='${i}'>${i}</a></li>`;
          } else if (i === currentPage - 3 || i === currentPage + 3) {
              pagLink += `<li class='page-item disabled'><a class='page-link'>...</a></li>`;
          }
      }

      // Next Button
      pagLink += `
      <li class='page-item ${currentPage === totalPages ? "disabled" : ""}'>
        <a class='page-link' href='#' data-page='${currentPage + 1}'>
          <i class='bx bx-chevron-right'></i>
        </a>
      </li>
    `;

      pagLink += "</ul>";
      document.getElementById("pagination").innerHTML = pagLink;

      // Add click event listeners to the pagination links
      document.querySelectorAll("#pagination .page-link").forEach((link) => {
          link.addEventListener("click", function (e) {
              e.preventDefault();
              const newPage = parseInt(this.getAttribute("data-page"));

              // Ensure the new page is within bounds
              if (newPage > 0 && newPage <= totalPages && newPage !== currentPage) {
                  // $("#maskbet").LoadingOverlay("show", {
                  //     background: "rgb(90,106,133,0.1)",
                  //     size: 3,
                  // });
                  callback(newPage); // Dynamically call the provided function
              }
          });
      });
  }
  
  $(".playertrans").click(function () {
      let direction = $(this).val();
      const tableWrapper = $(".table-wrapperaccount");
      const tableWrappers = document.querySelector(".table-wrapperaccount");
      const scrollAmount = 1000; // Adjust as needed
      const scrollOptions = {
          behavior: "smooth",
      };
      if (tableWrapper.length) {
          switch (direction) {
              case "lefttrans":
                  tableWrappers.scrollBy({ left: -scrollAmount, ...scrollOptions });
                  break;
              case "righttrans":
                  tableWrappers.scrollBy({ left: scrollAmount, ...scrollOptions });
                  break;
              case "betstart":
                  // Scroll to the absolute start (leftmost position)
                  tableWrapper.animate({ scrollLeft: 0 }, "slow");
                  break;
              case "betend":
                  const maxScrollLeft = tableWrapper[0].scrollWidth - tableWrapper[0].clientWidth;
                  tableWrapper.animate({ scrollLeft: maxScrollLeft }, "slow");
                  break;
              default:
                  break;
          }
      }
  });

  //table  scroll 
   function tableScroll() {
        const tableContainerBetting = document.querySelector(".table-wrapperaccount");
        const headerRowBetting = document.querySelector(".accheaderrow");

        tableContainerBetting.addEventListener("scroll", function () {
            if (tableContainerBetting.scrollTop > 0) {
                headerRowBetting.classList.add("sticky-header");
            } else {
                headerRowBetting.classList.remove("sticky-header");
            }
        });
  }
    tableScroll();

    //filter the table

});
