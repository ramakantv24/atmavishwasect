 <?php include('header.php'); ?>
  <!-- End Header -->

  <!-- ======= Hero Section ======= -->
  <div id="hero" class="hero22">

    <div class="icon-boxes position-relative">
      <div class="container position-relative">
        <!-- <div class="row gy-0 mt-3">
          <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="100" style="margin-left: 25%;">
            <div class="icon-box" style="border-radius:100%;">
              <div class="icon">25</div>
              <h4 class="title"><a href="" class="stretched-link">Total Members Helped</a></h4>
            </div>
          </div>
		  <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="icon-box" style="border-radius:100%;">
              <div class="icon">INR 25L</div>
              <h4 class="title"><a href="" class="stretched-link">Total Amount Paid</a></h4>
            </div>
          </div>
        </div> -->
        <div id="react-stats"></div>


      </div>
    </div>

  </div>




  <!-- End Hero Section -->

  <main id="main">


    <!-- ======= Testimonials Section ======= -->
    <div id="testimonials" class="testimonials  mt-3">
      <div class="container" data-aos="fade-up">

        <div class="section-header22">
          <h2>Cheque Distribution List</h2>
          <!-- <p>Voluptatem quibusdam ut ullam perferendis repellat non ut consequuntur est eveniet deleniti fignissimos eos quam</p> -->
        </div>

        <div class="slides-33 swiper" data-aos="fade-up" data-aos-delay="100">
          <div class="swiper-wrapper row" id="react-member-list">

            <!-- <div class="swiper-slide11 col-xl-6 col-md-6">
              <div class="testimonial-wrap">
                <div class="testimonial-item22">
                  <div class="d-flex align-items-center">
                    <img src="assets/img/testimonials/testimonials-1.jpg" class="testimonial-img flex-shrink-0" alt="">
                    <div>
                      <h3>Saul Goodman</h3>
                      <h4>Ceo &amp; Founder</h4>
                      
                    </div>
                  </div>
                 
                </div>
              </div>
            </div>

            <div class="swiper-slide11 col-xl-6 col-md-6">
              <div class="testimonial-wrap">
                <div class="testimonial-item22">
                  <div class="d-flex align-items-center">
                    <img src="assets/img/testimonials/testimonials-2.jpg" class="testimonial-img flex-shrink-0" alt="">
                    <div>
                      <h3>Sara Wilsson</h3>
                      <h4>Designer</h4>
                      
                    </div>
                  </div>
                  
                </div>
              </div>
            </div>

            <div class="swiper-slide11 col-xl-6 col-md-6">
              <div class="testimonial-wrap">
                <div class="testimonial-item22">
                  <div class="d-flex align-items-center">
                    <img src="assets/img/testimonials/testimonials-3.jpg" class="testimonial-img flex-shrink-0" alt="">
                    <div>
                      <h3>Jena Karlis</h3>
                      <h4>Store Owner</h4>
                      
                    </div>
                  </div>
                  
                </div>
              </div>
            </div>

            <div class="swiper-slide11 col-xl-6 col-md-6">
              <div class="testimonial-wrap">
                <div class="testimonial-item22">
                  <div class="d-flex align-items-center">
                    <img src="assets/img/testimonials/testimonials-4.jpg" class="testimonial-img flex-shrink-0" alt="">
                    <div>
                      <h3>Matt Brandon</h3>
                      <h4>Freelancer</h4>
                      
                    </div>
                  </div>
                  
                </div>
              </div>
            </div>

            <div class="swiper-slide11 col-xl-6 col-md-6">
              <div class="testimonial-wrap">
                <div class="testimonial-item22">
                  <div class="d-flex align-items-center">
                    <img src="assets/img/testimonials/testimonials-5.jpg" class="testimonial-img flex-shrink-0" alt="">
                    <div>
                      <h3>John Larson</h3>
                      <h4>Entrepreneur</h4>
                      
                    </div>
                  </div>
                 
                </div>
              </div>
            </div> -->
          </div>

        </div>

      </div>
    </div><!-- End Testimonials Section -->


  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  

<?php include('footer.php'); ?>

  <script type="text/babel">
    const StatsBox = () => {
      const [stats, setStats] = React.useState({ totalMembers: 0, totalAmount: 0 });
      const [loading, setLoading] = React.useState(true);

      React.useEffect(() => {
        fetch('https://manager.atmavishwasect.org/api/member/totals')
          .then(res => res.json())
          .then(({ status, data }) => {
            console.log('▶ stats from API', status, data);   // diagnostics
            if (status && data) {
              setStats({
                totalMembers: Number(data.totalMembers),
                totalAmount: Number(data.totalAmount)
              });
            }
            setLoading(false);
          })
          .catch(err => {
            console.error('Error fetching stats:', err);
            setLoading(false);
          });
      }, []);

      return (
        <div className="row gy-0 mt-3 justify-content-center text-center">
          <div className="col-12 col-md-6 col-xl-3 d-flex justify-content-center mb-3 mb-xl-0" data-aos="fade-up" data-aos-delay="100" >
            <div className="icon-box" style={{ borderRadius: '100%',width: '250px',height: '250px',display: 'flex',flexDirection: 'column',alignItems: 'center',justifyContent: 'center',margin: '0 auto' }}>
              <div className="icon">{loading ? '…' : stats.totalMembers}</div>
              <h4 className="title"><a href="#" className="stretched-link">Total Members Helped</a></h4>
            </div>
          </div>

          <div className="col-12 col-md-6 col-xl-3 d-flex justify-content-center mb-3 mb-xl-0" data-aos="fade-up" data-aos-delay="200">
            <div className="icon-box" style={{ borderRadius: '100%',width: '250px',height: '250px',display: 'flex',flexDirection: 'column',alignItems: 'center',justifyContent: 'center',margin: '0 auto' }}>
              <div className="icon">
                {loading ? '…' : `₹${stats.totalAmount.toLocaleString('en-IN')}`}
              </div>
              <h4 className="title"><a href="#" className="stretched-link">Total Amount Paid</a></h4>
            </div>
          </div>
        </div>
      );
    };

    ReactDOM.createRoot(document.getElementById('react-stats')).render(<StatsBox />);
  </script>

  <script type="text/babel">
    const MemberCard = ({ member, onView }) => (
      <div className="swiper-slide11 col-xl-6 col-md-6" key={member.id} onClick={() => onView(member)} style={{ cursor: 'pointer' }}>
        <div className="testimonial-wrap">
          <div className="testimonial-item22">
            <div className="d-flex align-items-center">
              <img src={"https://manager.atmavishwasect.org/images/members/" + member.image_url} className="testimonial-img flex-shrink-0" alt="" />
              <div>
                <h3>Name - {member.name}</h3>
                <h4>Card Number - {member.card_number}</h4>
                <h4>Age - {member.age}</h4>
                <h4>Card Validaty Date - {member.date_of_expiry}</h4>
                <h4>Total Family Members - {member.family_members}</h4>
                <h4>Amount - {member.amount}</h4>
              </div>
            </div>
          </div>
        </div>
      </div>
    );

    const MemberDetail = ({ member, onBack }) => (
      <div className="container mt-5">
        <button className="btn btn-secondary mb-3" onClick={onBack}>← Back to List</button>
        <div className="card">
          <div className="swiper-slide11 col-xl-12 col-md-12">
            <div className="testimonial-wrap">
              <div className="testimonial-item22">
                <div className="d-flex align-items-center">
                  <img src={"https://manager.atmavishwasect.org/images/members/" + member.image_url} className="testimonial-img flex-shrink-0" alt="" />
                  <div>
                    <h3>Name - {member.name}</h3>
                    <h4>Card Number - {member.card_number}</h4>
                    <h4>Mobile - {member.mobile}</h4>
                    <h4>Age - {member.age}</h4>
                    <h4>Card Validaty Date - {member.date_of_expiry}</h4>
                    <h4>Total Family Members - {member.family_members}</h4>
                    <h4>Address - {member.address}</h4>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide11 col-xl-12 col-md-12">
            <div class="testimonial-wrap">
              <div class="testimonial-item22">
                <div class="d-flex align-items-center">
                  {member.description}
                </div>
              </div>
            </div>
          </div>
          <div className="swiper-slide11 col-xl-12 col-md-12">
            <div className="testimonial-wrap">
              <div className="testimonial-item22">
                <div className="d-flex align-items-center">
                  <div className="row gy-4 portfolio-container">
                    {Array.isArray(member.gallery) && member.gallery.length > 0 ? (
                      member.gallery.map((imgUrl, idx) => (
                        <div className="col-xl-4 col-md-6 portfolio-item" key={idx}>
                          <div className="portfolio-wrap">
                            <a href={imgUrl} data-gallery="portfolio-gallery-app" className="glightbox">
                              <img src={imgUrl} className="img-fluid" alt="" />
                            </a>
                          </div>
                        </div>
                      ))
                    ) : (
                      <div className="col-12 text-center">
                        <p>No gallery images available.</p>
                      </div>
                    )}
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    );

    const MemberList = () => {
  const [members, setMembers] = React.useState([]);
  const [loading, setLoading] = React.useState(true);
  const [currentPage, setCurrentPage] = React.useState(1);
  const [searchTerm, setSearchTerm] = React.useState("");
  const [totalPages, setTotalPages] = React.useState(1);
  const [selectedMember, setSelectedMember] = React.useState(null);
  const membersPerPage = 6;

  React.useEffect(() => {
    setLoading(true);
    fetch(`https://manager.atmavishwasect.org/api/member/list?limit=${membersPerPage}&offset=${(currentPage - 1) * membersPerPage}&search=${encodeURIComponent(searchTerm)}`)
      .then(res => res.json())
      .then(data => {
        if (Array.isArray(data.data)) {
          setMembers(data.data);
          setTotalPages(data.total_pages || 1);
        } else {
          setMembers([]);
          setTotalPages(1);
        }
        setLoading(false);
      })
      .catch(err => {
        setMembers([]);
        setTotalPages(1);
        setLoading(false);
      });
  }, [currentPage, searchTerm]);

  // Use the paginated, filtered data from the API directly
  const currentMembers = members;

  const changePage = (page) => setCurrentPage(page);

  const generatePagination = () => {
    const pages = [];
    if (totalPages <= 6) {
      for (let i = 1; i <= totalPages; i++) {
        pages.push(i);
      }
    } else {
      if (currentPage <= 3) {
        pages.push(1, 2, 3, 4, '...', totalPages);
      } else if (currentPage >= totalPages - 2) {
        pages.push(1, '...', totalPages - 3, totalPages - 2, totalPages - 1, totalPages);
      } else {
        pages.push(1, '...', currentPage - 1, currentPage, currentPage + 1, '...', totalPages);
      }
    }
    return pages;
  };

  if (selectedMember) {
    return <MemberDetail member={selectedMember} onBack={() => setSelectedMember(null)} />;
  }

  return (
    <>
      {!selectedMember && (
        <>
          {/* 🔍 Search */}
          <div className="mb-3 text-center">
            <input
              type="text"
              placeholder="Search by amount"
              className="form-control w-50 mx-auto"
              value={searchTerm}
              onChange={e => {
                setSearchTerm(e.target.value);
                setCurrentPage(1); // Reset to page 1 when searching
              }}
            />
          </div>
        </>
      )}

      {loading ? (
        <p className="text-center">Loading...</p>
      ) : currentMembers.length === 0 ? (
        <p className="text-center">No matching members found.</p>
      ) : (
        <>
          {currentMembers.map(member => (
            <MemberCard member={member} key={member.id} onView={setSelectedMember} />
          ))}

          {/* Bootstrap Pagination */}
          <nav aria-label="Page navigation" className="d-flex justify-content-center mt-4">
            <ul className="pagination">
              {generatePagination().map((item, index) => (
                <li
                  key={index}
                  className={`page-item ${item === currentPage ? 'active' : ''} ${item === '...' ? 'disabled' : ''}`}
                >
                  {item === '...' ? (
                    <span className="page-link">...</span>
                  ) : (
                    <button className="page-link" onClick={() => setCurrentPage(item)}>
                      {item}
                    </button>
                  )}
                </li>
              ))}
            </ul>
          </nav>
        </>
      )}
    </>
  );
};

    ReactDOM.createRoot(document.getElementById('react-member-list')).render(<MemberList />);
  </script>